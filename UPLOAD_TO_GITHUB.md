# Upload to GitHub

Repository URL to create:

```text
https://github.com/sobhbh/Masar-SOC-Web-Attack-Detection-Lab
```

## Commands

Extract the ZIP, open Git Bash inside the repository folder, then run:

```bash
git init
git branch -M main
git add .
git commit -m "docs: publish Masar SOC web attack detection lab"
git remote add origin https://github.com/sobhbh/Masar-SOC-Web-Attack-Detection-Lab.git
git push -u origin main
```

## Stronger Commit History

```bash
git init
git branch -M main

git add README.md assets docs DISCLAIMER.md SECURITY.md
git commit -m "docs: add lab overview, evidence, and architecture"

git add detections config sample-data
git commit -m "feat: add Apache Splunk detections and sample logs"

git add application
git commit -m "feat: add reconstructed vulnerable and patched applications"

git add evidence reports PROJECT_CHECKLIST.md
git commit -m "docs: add sanitized evidence and incident reports"

git remote add origin https://github.com/sobhbh/Masar-SOC-Web-Attack-Detection-Lab.git
git push -u origin main
```

Create the empty repository on GitHub before running the final two commands.
