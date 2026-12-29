#!/usr/bin/env python3
"""Cross-platform setup script for the Freshblogs Laravel project.

Run from the project root:
    python setup.py
"""
import os
import shutil
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent


def run(cmd, **kwargs):
    print(f"\n$ {' '.join(cmd)}")
    result = subprocess.run(cmd, cwd=ROOT, **kwargs)
    if result.returncode != 0:
        print(f"\n[ERROR] Command failed with exit code {result.returncode}: {' '.join(cmd)}")
        sys.exit(result.returncode)


def check_tool(name):
    path = shutil.which(name)
    if not path:
        print(f"[ERROR] '{name}' not found on PATH. Please install it first.")
        sys.exit(1)
    print(f"[OK] {name}: {path}")
    return path


def clean_composer_tmp():
    composer_dir = ROOT / "vendor" / "composer"
    if not composer_dir.exists():
        return
    removed = 0
    for pattern in ("tmp-*.zip", "tmp-*.zip~"):
        for f in composer_dir.glob(pattern):
            try:
                f.unlink()
                removed += 1
            except OSError as e:
                print(f"[WARN] Could not remove {f}: {e}")
    if removed:
        print(f"[CLEAN] Removed {removed} stale composer tmp file(s).")


def main():
    print("=== Freshblogs project setup ===")
    print(f"Project root: {ROOT}")

    # Warn about non-ASCII paths (breaks PHP on Windows)
    try:
        str(ROOT).encode("ascii")
    except UnicodeEncodeError:
        print("\n[WARN] Project path contains non-ASCII characters.")
        print("       PHP on Windows cannot handle these in paths (causes 'server.php not found').")
        print("       Move the project to an ASCII-only path, e.g. C:\\freshblogs, then rerun.\n")

    php_path = check_tool("php")
    composer_path = check_tool("composer")

    # Clean leftover corrupted tmp zips from previous interrupted installs
    clean_composer_tmp()

    # Composer install
    run([composer_path, "install", "--no-interaction", "--prefer-dist"])

    # Node dependencies (if package.json present)
    if (ROOT / "package.json").exists():
        npm = shutil.which("npm") or shutil.which("bun")
        if npm:
            run([npm, "install"])
        else:
            print("[WARN] No npm/bun found; skipping frontend dependencies.")

    # Environment file
    env = ROOT / ".env"
    env_example = ROOT / ".env.example"
    if not env.exists() and env_example.exists():
        shutil.copyfile(env_example, env)
        print("[OK] Created .env from .env.example")

    # Generate app key if artisan exists
    artisan = ROOT / "artisan"
    if artisan.exists():
        run([php_path, "artisan", "key:generate", "--force"])

    # Storage link
    if artisan.exists():
        subprocess.run([php_path, "artisan", "storage:link"], cwd=ROOT)

    print("\n=== Setup complete ===")
    print("Next steps:")
    print("  1. Edit .env with your database credentials.")
    print("  2. Run: php artisan migrate")
    print("  3. Run: php artisan serve")


if __name__ == "__main__":
    main()
