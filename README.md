# Noor Quran

Noor Quran is a small and simple Quran website built with HTML, CSS, and JavaScript.

## Features

- Arabic interface with RTL layout
- Light mode and dark mode
- Search for any Surah
- Show the full Surah text in one reading view
- Play Surah audio
- Responsive design for phones, tablets, and computers

## Run locally

From the project directory, run:

    python3 -m http.server 3000 --bind 127.0.0.1

Open http://localhost:3000. The existing PHP server also works locally.

## Deploy to Vercel

Import the GitHub repository. The checked-in Vercel configuration builds to
the dist directory. No PHP runtime or environment variables are needed.

## Quran data

The text is served from the bundled Al Quran Cloud JSON snapshot.
Audio is streamed from Islamic Network and requires internet access.
See [data sources](src/DATA-SOURCE.md).
