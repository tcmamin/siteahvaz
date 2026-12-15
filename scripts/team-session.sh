#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ROOT_DIR="$(cd "$SCRIPT_DIR/.." && pwd)"

exec python3 - "$ROOT_DIR" "$@" <<'PY'
import glob
import json
import os
import shutil
import subprocess
import sys
import tempfile
import time
import urllib.parse

root_dir = sys.argv[1]
raw_args = sys.argv[2:]
os.chdir(root_dir)


def parse_args(argv):
    opts = {
        "action": "",
        "editor": "",
        "note": "",
        "message": "",
        "message_file": "",
        "changes": [],
        "changes_file": "",
        "files": [],
        "force": False,
        "skip_build": False,
    }
    i = 0
    while i < len(argv):
        arg = argv[i]
        key = arg.lstrip("-").lower().replace("-", "")
        if key in ("force", "skipbuild"):
            opts["force" if key == "force" else "skip_build"] = True
            i += 1
            continue
        if i + 1 >= len(argv):
            sys.stderr.write(f"Missing value for argument: {arg}\n")
            sys.exit(1)
        val = argv[i + 1]
        if key == "action":
            opts["action"] = val
        elif key == "editor":
            opts["editor"] = val
        elif key == "note":
            opts["note"] = val
        elif key == "message":
            opts["message"] = val
        elif key == "messagefile":
            opts["message_file"] = val
        elif key == "changes":
            opts["changes"].append(val)
        elif key == "changesfile":
            opts["changes_file"] = val
        elif key == "files":
            opts["files"].append(val)
        else:
            sys.stderr.write(f"Unknown argument: {arg}\n")
            sys.exit(1)
        i += 2

    if opts["action"] not in ("status", "start", "log", "deploy", "finish"):
        sys.stderr.write("Usage: scripts/team-session.sh --action <status|start|log|deploy|finish> [options]\n")
        sys.exit(1)
    return opts


def load_env(path):
    if not os.path.exists(path):
        sys.stderr.write("Missing .env file in workspace root. Copy .env.example to .env and fill TEAM_SYNC_KEY and FTP credentials.\n")
        sys.exit(1)
    cfg = {}
    with open(path, encoding="utf-8") as f:
        for raw in f:
            line = raw.strip()
            if line and not line.startswith("#") and "=" in line:
                k, v = line.split("=", 1)
                cfg[k.strip()] = v.strip()
    return cfg


opts = parse_args(raw_args)
cfg = load_env(os.path.join(root_dir, ".env"))

editor = opts["editor"] or cfg.get("TEAM_EDITOR") or "امین"
api_url = "https://siteahvaz.ir/wp-json/ahvazsite/v1/team-lock"
repo_url = "https://github.com/tcmamin/siteahvaz"
team_key = cfg.get("TEAM_SYNC_KEY", "")
ftp_server = cfg.get("FTP_SERVER", "")
ftp_user = cfg.get("FTP_USERNAME", "")
ftp_pass = cfg.get("FTP_PASSWORD", "")

message = opts["message"]
if opts["message_file"] and os.path.exists(opts["message_file"]):
    with open(opts["message_file"], encoding="utf-8") as f:
        file_msg = f.read().strip()
        if file_msg:
            message = file_msg

changes_list = [c.strip() for c in opts["changes"] if c and c.strip()]
if opts["changes_file"] and os.path.exists(opts["changes_file"]):
    with open(opts["changes_file"], encoding="utf-8") as f:
        for line in f:
            t = line.strip()
            if t:
                changes_list.append(t)


def get_team_status():
    url = f"{api_url}?t={int(time.time())}"
    res = subprocess.run(["curl", "-sL", url], capture_output=True, text=True, timeout=20)
    if res.returncode != 0 or not res.stdout.strip():
        raise RuntimeError(f"Could not reach {api_url}")
    return json.loads(res.stdout)


def invoke_team_api(payload):
    body_json = json.dumps(payload, ensure_ascii=False)
    fd, tmp_path = tempfile.mkstemp(prefix="team-api-", suffix=".json")
    try:
        with os.fdopen(fd, "w", encoding="utf-8") as f:
            f.write(body_json)
        res = subprocess.run(
            [
                "curl", "-sS", "-w", "\nHTTP_CODE:%{http_code}", "-X", "POST", api_url,
                "-H", "Content-Type: application/json; charset=utf-8",
                "-H", f"X-Ahv-Team-Key: {team_key}",
                "--data-binary", f"@{tmp_path}",
            ],
            capture_output=True,
            text=True,
            timeout=30,
        )
        if res.returncode != 0:
            raise RuntimeError(f"Team API curl failed: {res.stderr.strip()}")
        parts = res.stdout.rsplit("\nHTTP_CODE:", 1)
        body_text = parts[0] if len(parts) > 0 else ""
        code = int(parts[1].strip()) if len(parts) > 1 else 0
        parsed = json.loads(body_text) if body_text.strip() else {}
        return {"code": code, "body": parsed}
    finally:
        if os.path.exists(tmp_path):
            os.remove(tmp_path)


def get_git_changed_files(path_filter=""):
    cmd = ["git", "status", "--porcelain"]
    if path_filter:
        cmd.extend(["--", path_filter])
    res = subprocess.run(cmd, capture_output=True, text=True)
    if res.returncode != 0:
        raise RuntimeError("git status failed")
    files = []
    for raw_line in res.stdout.splitlines():
        if len(raw_line) > 3:
            p = raw_line[3:].strip().strip('"')
            if " -> " in p:
                p = p.split(" -> ")[-1].strip('"')
            p = p.replace("\\", "/")
            if p and p not in files:
                files.append(p)
    return files


def invoke_theme_deploy():
    if not opts["skip_build"]:
        print("[1/2] Building Tailwind CSS...")
        res = subprocess.run(["npm", "run", "build"], capture_output=True, text=True)
        if res.returncode != 0:
            sys.stderr.write(res.stdout + res.stderr)
            raise RuntimeError("npm run build failed")
        css_files = sorted(glob.glob(os.path.join("dist", "assets", "*.css")))
        if css_files:
            os.makedirs(os.path.join("wordpress-theme", "ahvazsite", "assets"), exist_ok=True)
            shutil.copy2(css_files[0], os.path.join("wordpress-theme", "ahvazsite", "assets", "ahvazsite.css"))

    changed = [p for p in get_git_changed_files("wordpress-theme/ahvazsite/") if os.path.exists(p)]
    if not changed:
        print("No modified theme files to upload via FTPS.")
        return []

    print(f"[2/2] Uploading {len(changed)} changed file(s) via FTPS...")
    prefix = "wordpress-theme/ahvazsite/"
    for norm in changed:
        remote_rel = norm[len(prefix):] if norm.startswith(prefix) else norm
        encoded_rel = urllib.parse.quote(remote_rel, safe="/")
        url = f"ftp://{ftp_server}/wp-content/themes/ahvazsite/{encoded_rel}"
        print(f"  -> {remote_rel}")
        res = subprocess.run(
            [
                "curl", "--ssl-reqd", "--tlsv1.2", "--tls-max", "1.2", "--ftp-pasv", "-k", "--ftp-create-dirs",
                "--silent", "--show-error", "--fail",
                "--user", f"{ftp_user}:{ftp_pass}",
                "-T", norm, url,
            ],
            capture_output=True,
            text=True,
            timeout=120,
        )
        if res.returncode != 0:
            raise RuntimeError(f"FTPS upload failed for {norm}: {res.stderr.strip()}")
    return changed


action = opts["action"]

if action == "status":
    st = get_team_status()
    if st.get("active"):
        print(f"LOCKED | Editor: {st.get('editor', '')} | Started: {st.get('started_at', '')} | Note: {st.get('note', '')}")
    else:
        print("FREE | No active editing session.")
    sys.exit(0)

if action == "start":
    st = get_team_status()
    if st.get("active") and not opts["force"] and st.get("editor") != editor:
        print(f"BLOCKED: Site is currently locked by '{st.get('editor', '')}' since {st.get('started_at', '')} (Note: {st.get('note', '')}).")
        sys.exit(2)

    print("Syncing latest changes from GitHub...")
    pull_res = subprocess.run(["git", "pull", "--rebase", "--autostash", "origin", "main"])
    if pull_res.returncode != 0:
        raise RuntimeError("git pull --rebase origin main failed. Please resolve local changes first.")

    print("Checking FTPS connectivity...")
    ftp_res = subprocess.run(
        [
            "curl", "--ssl-reqd", "--ftp-pasv", "-k", "--list-only",
            "--silent", "--show-error", "--fail",
            "--user", f"{ftp_user}:{ftp_pass}",
            f"ftp://{ftp_server}/wp-content/themes/ahvazsite/",
        ],
        capture_output=True,
        text=True,
        timeout=20,
    )
    if ftp_res.returncode != 0:
        raise RuntimeError(f"FTPS connection check failed: {ftp_res.stderr.strip()}")

    print(f"Activating WordPress live editing status for '{editor}'...")
    res = invoke_team_api({
        "action": "start",
        "editor": editor,
        "note": opts["note"] or message,
        "force": bool(opts["force"]),
    })
    if res["code"] != 200:
        raise RuntimeError(f"Team lock API returned HTTP {res['code']}: {json.dumps(res['body'], ensure_ascii=False)}")
    print(f"SESSION_STARTED | Editor: {editor} | Started: {res['body'].get('started_at', '')}")
    sys.exit(0)

if action == "log":
    log_text = opts["note"] or message or (" | ".join(changes_list) if changes_list else "ثبت فعالیت در جلسه کاری")
    res = invoke_team_api({
        "action": "log",
        "editor": editor,
        "note": log_text,
        "files": opts["files"],
    })
    if res["code"] != 200:
        raise RuntimeError(f"Team log API returned HTTP {res['code']}")
    print(f"LOG_RECORDED | Editor: {editor} | Note: {log_text}")
    sys.exit(0)

if action == "deploy":
    uploaded = invoke_theme_deploy()
    if uploaded:
        deploy_note = opts["note"] or message or f"آپلود زنده {len(uploaded)} فایل قالب روی سرور"
        try:
            invoke_team_api({
                "action": "log",
                "editor": editor,
                "note": deploy_note,
                "files": uploaded,
            })
        except Exception:
            print("Warning: deploy succeeded, but live activity log call failed.")
    print(f"DEPLOY_OK | Uploaded: {len(uploaded)}")
    sys.exit(0)

if action == "finish":
    uploaded = invoke_theme_deploy()
    commit_msg = message or opts["note"] or "به‌روزرسانی سایت"
    full_msg = f"[{editor}] {commit_msg}"

    all_changed = get_git_changed_files()
    commit_sha = ""
    commit_url = ""

    if all_changed:
        print(f"Committing and pushing {len(all_changed)} file(s) to GitHub...")
        subprocess.run(["git", "add", "."], check=True)
        commit_body = ""
        if changes_list:
            bullets = "\n".join(f"- {c}" for c in changes_list)
            commit_body = f"\n\n{bullets}"
        fd, msg_tmp = tempfile.mkstemp(prefix="commit-msg-", suffix=".txt")
        try:
            with os.fdopen(fd, "w", encoding="utf-8") as f:
                f.write(full_msg + commit_body)
            c_res = subprocess.run(["git", "commit", "-F", msg_tmp])
            if c_res.returncode != 0:
                raise RuntimeError("git commit failed.")
        finally:
            if os.path.exists(msg_tmp):
                os.remove(msg_tmp)

        p_res = subprocess.run(["git", "push", "origin", "main"])
        if p_res.returncode != 0:
            raise RuntimeError("git push origin main failed.")

        commit_sha = subprocess.check_output(["git", "rev-parse", "HEAD"], text=True).strip()
        if commit_sha:
            commit_url = f"{repo_url}/commit/{commit_sha}"
    else:
        print("No local Git changes to commit.")

    merged_files = list(dict.fromkeys([f for f in (all_changed + opts["files"]) if f]))

    print("Releasing WordPress editing lock and logging session details...")
    res = invoke_team_api({
        "action": "finish",
        "editor": editor,
        "summary": commit_msg,
        "changes": changes_list,
        "files": merged_files,
        "commit_sha": commit_sha,
        "commit_url": commit_url,
    })
    if res["code"] != 200:
        raise RuntimeError(f"Team unlock API returned HTTP {res['code']}")
    print(f"SESSION_FINISHED | Editor: {editor} | Commit: {commit_url} | Summary: {commit_msg}")
    sys.exit(0)
PY
