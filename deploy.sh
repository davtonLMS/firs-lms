#!/bin/sh
set -e
git add .
git commit -m "upload new changes"
(git push) || true
#git push origin master
