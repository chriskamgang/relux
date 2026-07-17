#!/bin/bash
# Capture les screenshots du simulateur pour le site vitrine
# Usage: Navigue dans l'app sur le simulateur, puis lance ce script pour chaque ecran

DEST="$(dirname "$0")/public/images/screenshots"
mkdir -p "$DEST"

echo "Quel ecran capturer ?"
echo "1) home"
echo "2) favorites"
echo "3) messages"
echo "4) profile"
read -p "Choix (1-4): " choice

case $choice in
    1) NAME="home" ;;
    2) NAME="favorites" ;;
    3) NAME="messages" ;;
    4) NAME="profile" ;;
    *) echo "Choix invalide"; exit 1 ;;
esac

xcrun simctl io booted screenshot "$DEST/$NAME.png"
echo "Screenshot sauvegarde: $DEST/$NAME.png"
