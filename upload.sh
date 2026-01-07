#!/bin/bash

# Folder Windows (source)
WIN_VIDEOS="/mnt/e/video"
WIN_FILES="/mnt/e/file"

# Folder Laravel storage (target)
STORAGE_VIDEOS="storage/app/public/videos"
STORAGE_FILES="storage/app/public/files"

# Buat folder storage kalau belum ada
mkdir -p "$STORAGE_VIDEOS"
mkdir -p "$STORAGE_FILES"

# Copy semua video dari Windows
echo "📹 Copying videos..."
for v in "$WIN_VIDEOS"/*.mp4; do
    [ -f "$v" ] && cp -v "$v" "$STORAGE_VIDEOS/"
done

# Copy semua file PDF dari Windows
echo "📄 Copying files..."
for f in "$WIN_FILES"/*.pdf; do
    [ -f "$f" ] && cp -v "$f" "$STORAGE_FILES/"
done

# Set permission
echo "🔧 Setting permissions..."
for f in "$STORAGE_VIDEOS"/*.mp4; do
    [ -f "$f" ] && chmod 644 "$f"
done

for f in "$STORAGE_FILES"/*.pdf; do
    [ -f "$f" ] && chmod 644 "$f"
done

echo "✅ Upload selesai!"
