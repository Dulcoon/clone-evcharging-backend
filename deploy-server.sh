#!/bin/bash
set -e

# Credential
APIKEY="Th3Ap1K34"
TYPE="jenkins"

# Location service
COMPOSER=$(which composer)
PHP=$(which php)
GIT=$(which git)
SUPERVISOR=$(which supervisorctl || true)

# Other config
PROJECT_DEFAULT="heliocharge"
PHPVER="8.4"

# Others Params
DATE=$(date "+%a, %d %b %Y @ %H:%M:%S")
SERVER_NAME=$(hostname)

# Git Branch & Repository Name
BRANCH=$(git rev-parse --abbrev-ref HEAD)
REPO_URL=$(git config --get remote.origin.url)

# Normalisasi nama repo agar selalu clean
CLEAN_REPO=$(basename -s .git "$REPO_URL")

# cek branch untuk menentukan supervisor yang digunakan
case "${BRANCH}" in
  dev|staging)
    PROJECT="stg-${PROJECT_DEFAULT}"
    ;;
  *)
    echo "⚠️ Using default project name ${PROJECT_DEFAULT} of branch ${BRANCH} "
    PROJECT="${PROJECT_DEFAULT}"
    ;;
esac

# SUPERCONFIG="${PROJECT}-reverb:* ${PROJECT}-worker:* ${PROJECT}-worker-webhook:* ${PROJECT}-worker-album:* ${PROJECT}-schedule:* ${PROJECT}-worker-priority:* ${PROJECT}-worker-reminder:*"
# SUPERCONFIG="${PROJECT}-reverb:* ${PROJECT}-worker-webhook:* ${PROJECT}-worker-album:* ${PROJECT}-schedule:* ${PROJECT}-worker-priority:* ${PROJECT}-worker-reminder:*"


# Function to send message to telegram webhook
send_telegram() {
  MESSAGE="$1"
  curl -s -X POST "https://dev-merchantapi.payqr.asia/api/telebot/send-telegram" \
    -H "Content-Type: application/json" \
    -d "{\"apikey\":\"${APIKEY}\",\"type\":\"${TYPE}\",\"message\":\"${MESSAGE}\"}" > /dev/null
}


echo "⚠️ Stash updated files..."
${GIT} stash

echo "📦 Pulling latest code from ${CLEAN_REPO} to ${SERVER_NAME}..."
${GIT} pull origin ${BRANCH}

echo "⛔ Remove composer.lock file..."
rm composer.lock

echo "➡️  Running composer install..."
${PHP}${PHPVER} ${COMPOSER} install

echo "➡️  Running artisan migrate..."
${PHP}${PHPVER} artisan migrate

# echo "➡️  Check supervisor..."
# echo "🔧 Using supervisor config: ${SUPERCONFIG}"
# ${SUPERVISOR} status ${SUPERCONFIG} || true

# echo "➡️  Restart supervisor..."
# ${SUPERVISOR} restart ${SUPERCONFIG} || true

echo "➡️  Change permission to www-data..."
chown -R www-data:www-data . || true

echo "💬  Send to telegram..."
send_telegram "🚀 *MANUAL DEPLOYMENT #${CLEAN_REPO}* 🚀\n\n🌿 Branch: *${BRANCH}*\n📌 Server : *${SERVER_NAME}*\n\n📅 At: ${DATE}\n🆙 Status: *SUCCESS*"

echo "🆙 Deployment finished successfully!"
