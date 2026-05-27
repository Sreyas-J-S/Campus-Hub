import subprocess
import os
import sys

def main(file_path):
    # Locate the run.php script
    script_dir = os.path.dirname(os.path.abspath(__file__))
    php_script = os.path.join(script_dir, "run.php")
    
    print("Delegating to PHP Vector PDF Generator...")
    # Invoke the PHP script
    result = subprocess.run(["php", php_script, file_path])
    sys.exit(result.returncode)

if __name__ == '__main__':
    if len(sys.argv) < 2:
        print("Usage: python3 run.py <names_file.txt>")
        sys.exit(1)
    file_path = sys.argv[1]
    main(file_path)
