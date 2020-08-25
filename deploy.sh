#!/bin/sh
set -e

#vendor/bin/phpunit

git add .
git commit -m "upload new changes"


(git push) || true

#git fetch
git checkout production
git merge master

git push origin production

git checkout master
