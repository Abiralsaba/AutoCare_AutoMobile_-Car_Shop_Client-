#!/usr/bin/env python3
import os
from pathlib import Path
import re
import secrets
import subprocess


def local_configuration(path, database, user, testing=False):
    if path.exists():
        content = path.read_text()
        fields = dict(re.findall(r"^([A-Z_]+)=(.*)$", content, flags=re.M))
        if fields.get("DB_DATABASE") != database or fields.get("DB_USERNAME") != user:
            raise SystemExit(f"{path.name} already points to a different database or user.")
        password = fields.get("DB_PASSWORD", "")
        if not re.fullmatch(r"[0-9a-f]{48}", password):
            raise SystemExit(f"{path.name} contains a custom database password. Set up that account manually.")
        return password

    password = secrets.token_hex(24)
    content = Path(".env.example").read_text()
    values = {
        "DB_HOST": "127.0.0.1",
        "DB_PORT": os.environ.get("AUTOCARE_DB_PORT", "3307"),
        "DB_DATABASE": database,
        "DB_USERNAME": user,
        "DB_PASSWORD": password,
    }
    if testing:
        values.update(APP_ENV="testing", SESSION_DRIVER="array", CACHE_STORE="array", QUEUE_CONNECTION="sync")
    for key, value in values.items():
        content = re.sub(rf"^{key}=.*$", "", content, flags=re.M)
        content += f"\n{key}={value}"
    with open(path, "x", opener=lambda name, flags: os.open(name, flags, 0o600)) as env_file:
        env_file.write(content.strip() + "\n")
    return password


def main():
    os.chdir(Path(__file__).resolve().parent.parent)
    subprocess.run(["scripts/local-db", "start"], check=True)
    xampp = Path(os.environ.get("AUTOCARE_XAMPP", "/Applications/XAMPP/xamppfiles"))
    socket = Path.cwd() / ".local/mariadb.sock"
    user = subprocess.check_output(["id", "-un"], text=True).strip()
    client = [str(xampp / "bin/mysql"), "--no-defaults", f"--socket={socket}", f"--user={user}"]
    for database, account, env in (
        ("auto_care_db", "auto_care_app", ".env"),
        ("auto_care_test_db", "auto_care_test", ".env.testing"),
    ):
        password = local_configuration(Path(env), database, account, testing=env.endswith("testing"))
        sql = f"""
        CREATE DATABASE IF NOT EXISTS `{database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
        CREATE USER IF NOT EXISTS '{account}'@'127.0.0.1' IDENTIFIED BY '{password}';
        GRANT ALL ON `{database}`.* TO '{account}'@'127.0.0.1';
        """
        result = subprocess.run(client, input=sql, text=True, capture_output=True)
        if result.returncode:
            raise SystemExit(f"MariaDB provisioning failed for {database} (exit {result.returncode}).")
        print(f"{database} is ready.")


if __name__ == "__main__":
    main()
