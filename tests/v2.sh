#!/usr/bin/env bash
set -euo pipefail

# Run against a test database: successful DELETE requests leave test books in the trash.
BASE=${API_BASE:-http://localhost:8000}
COOKIE_JAR=${COOKIE_JAR:?Set COOKIE_JAR to a file for a logged-in manager session}
OUT_DIR=${OUT_DIR:-/tmp/tp-api-v2}
mkdir -p "$OUT_DIR"

curl -sS -b "$COOKIE_JAR" -c "$COOKIE_JAR" "$BASE/api/csrf" > "$OUT_DIR/csrf.json"
CSRF_TOKEN=$(php -r '$d=json_decode(file_get_contents($argv[1]), true); echo $d["jeton"] ?? "";' "$OUT_DIR/csrf.json")
if [[ -z "$CSRF_TOKEN" ]]; then
    echo 'Could not obtain a CSRF token; check the manager session.' >&2
    exit 1
fi

call() {
    local name=$1 expected=$2
    shift 2
    local actual
    actual=$(curl -sS -b "$COOKIE_JAR" -c "$COOKIE_JAR" -o "$OUT_DIR/$name.json" -w '%{http_code}' "$@")
    printf '%s\n' "$actual" > "$OUT_DIR/$name.status"
    if [[ "$actual" != "$expected" ]]; then
        echo "$name: expected HTTP $expected, got $actual" >&2
        cat "$OUT_DIR/$name.json" >&2
        return 1
    fi
}

call liste 200 "$BASE/api/v2/livres?page=1&limite=5"
call liste_filtre 200 "$BASE/api/v2/livres?page=1&limite=5&categorie=1"
call une 200 "$BASE/api/v2/livres/1"
call absente 404 "$BASE/api/v2/livres/99999999"
call pagination_invalide 400 "$BASE/api/v2/livres?page=0&limite=5"
call validation 400 -H "X-CSRF-Token: $CSRF_TOKEN" -H 'Content-Type: application/json' \
    -d '{"titre":"","auteur":"Test","categorie_id":1,"stock":-1}' "$BASE/api/v2/livres"

BODY=$(php -r 'echo json_encode(["titre" => "Test API v2 " . time(), "auteur" => "Test TP", "categorie_id" => 1, "stock" => 1]);')
call creation 201 -H "X-CSRF-Token: $CSRF_TOKEN" -H 'Content-Type: application/json' -d "$BODY" "$BASE/api/v2/livres"
ID=$(php -r '$d=json_decode(file_get_contents($argv[1]), true); echo $d["id"] ?? "";' "$OUT_DIR/creation.json")
if [[ -z "$ID" ]]; then
    echo 'Create response did not contain a book ID.' >&2
    exit 1
fi

BODY=$(php -r 'echo json_encode(["titre" => "Test API v2 modifié " . time(), "auteur" => "Test TP", "categorie_id" => 1, "stock" => 2]);')
call modification 200 -X PUT -H "X-CSRF-Token: $CSRF_TOKEN" -H 'Content-Type: application/json' -d "$BODY" "$BASE/api/v2/livres/$ID"
call suppression 204 -X DELETE -H "X-CSRF-Token: $CSRF_TOKEN" "$BASE/api/v2/livres/$ID"
call apres_suppression 404 "$BASE/api/v2/livres/$ID"

echo "v2 responses saved in $OUT_DIR"
