#!/bin/sh
set -eu

mkdir -p dist/assets dist/src
cp index.html dist/
cp assets/quran.css assets/quran.js dist/assets/
cp src/quran-data.json dist/src/
