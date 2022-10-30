#!/bin/sh
set -e

echo "Starting SSH ..."
service ssh start

# most of the values are hardcoded at the moment, i.e. they will be
# the same in all environments
# but passwords and keys are to be set in Bitbucket variables

cat > .env << EOF
APP_KEY=${APP_KEY}

DB_CONNECTION=mysql
DB_HOST=${DB_HOST}
DB_PORT=${DB_PORT}
DB_DATABASE=${DB_DATABASE}
DB_USERNAME=${DB_USERNAME}
DB_PASSWORD="${DB_PASSWORD}"
DB_SSLMODE=${DB_SSLMODE:-prefer}

AZURE_STORAGE_NAME=ecommercedatastorage
AZURE_STORAGE_KEY=${AZURE_STORAGE_KEY}
AZURE_STORAGE_CONTAINER=e-commercestore
AZURE_STORAGE_URL=https://ecommercedatastorage.blob.core.windows.net
SCREENSHOT_API_URL=https://screenshots.medvantx.com
MANUFACTURER_PORTAL_BASE_URL=https://manufacturer.medvantx.com
ECOMMERCE_PORTAL_BASE_URL=https://ecommerce.medvantx.com
#API-DEV
KEYCLOAK_REALM_PUBLIC_KEY="MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAlTh+npLhcAwqsU3mAZd4m7A4Tk73A50iNoNyJM/erySC08LUrzxWi6+B/BR0dt10qUZEQy3otJVrWvnUcddhqPRL+YMbkMqef69QelQBhZdgHcCI52O7KmheGJHmYPO0gsqApqj9oFlyhHq15PkwCGPtN0mEq/azAMVxRBMYtYSZm0TBNU5tk+xiXxKD3Y2qE8RHHMANBW0n4i5aMThtlUNbGhMj+Z3uA1qWaNGgwbiZODIV0mlnpvmMCqoeNmEd+SirGdsMXh8iWF+psblK41Mv34QKI+pOBS7uCij7uokV+ytX9SgMafpjeSHDtymDyvrsiqp3f5H702STi0RNrQIDAQAB"
OLD_API_SERVER="https://api-dev.medvantxos.com"
EASYSHIP_TOKEN="${EASYSHIP_TOKEN}"
ADMIN_DOCS=false
UNSPLASH_APP_ID="dT6w1eGGMeCb_TNGKBXBKlhodcBOamKMxZWxlePAY74"
UNSPLASH_SECRET="${UNSPLASH_SECRET}"
UNSPLASH_CALLBACK_URL="urn:ietf:wg:oauth:2.0:oob"
UNSPLASH_APP_NAME="${APP_NAME:-App}"
GUEST_TOKEN="${GUEST_TOKEN}"
MEDVANTX_INTEGRATE_LOGIN="default-superuser@medvantx.com"
MEDVANTX_INTEGRATE_PASS="${MEDVANTX_INTEGRATE_PASS}"
MEDVANTX_INTEGRATE_DOMAIN="https://api-dev.medvantxos.com"

EOF

sh -c $@
