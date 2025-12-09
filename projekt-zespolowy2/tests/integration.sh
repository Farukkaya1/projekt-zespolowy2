#!/bin/bash
set -e

# Integration tests used by CI and locally (export BASE=http://127.0.0.1:8000)

AUTH_HEADER="Authorization: Bearer KAYA_SECRET_2025"

echo "Health check..."
curl -s "$BASE/api/health.php" | jq .

echo "1) Bad payload -> expect 400"
STATUS=$(curl -s -o /dev/null -w "%{http_code}" -X POST "$BASE/api/submit.php" -H "Content-Type: application/json" -H "$AUTH_HEADER" -d '{"name":""}')
if [ "$STATUS" -eq 400 ]; then
  echo "✅ Test 1 passed (expected 400, got $STATUS)"
else
  echo "❌ Test 1 failed (expected 400, got $STATUS)"
  exit 1
fi

echo "2) Create new -> expect 201 or 409 (if duplicate in DB)"
STATUS=$(curl -s -o /dev/null -w "%{http_code}" -X POST "$BASE/api/submit.php" -H "Content-Type: application/json" -H "$AUTH_HEADER" -d '{"name":"CI Test","email":"ci_test@example.com","price":10,"birthDate":"2000-01-01","code":"CI-1234"}')
if [ "$STATUS" -eq 201 ] || [ "$STATUS" -eq 409 ]; then
  echo "✅ Test 2 ok (got $STATUS)"
else
  echo "❌ Test 2 failed (got $STATUS)"
  exit 1
fi

echo "3) Not found -> expect 404"
STATUS=$(curl -s -o /dev/null -w "%{http_code}" "$BASE/api/notexists.php" -H "$AUTH_HEADER")
if [ "$STATUS" -eq 404 ]; then
  echo "✅ Test 3 passed (expected 404, got $STATUS)"
else
  echo "❌ Test 3 failed (expected 404, got $STATUS)"
  exit 1
fi

echo "4) No token -> expect 401/403 on submit"
STATUS=$(curl -s -o /dev/null -w "%{http_code}" -X POST "$BASE/api/submit.php" -H "Content-Type: application/json" -d '{"name":"Test"}')
if [ "$STATUS" -eq 401 ] || [ "$STATUS" -eq 403 ]; then
  echo "✅ Test 4 passed (expected 401/403, got $STATUS)"
else
  echo "❌ Test 4 failed (expected 401/403, got $STATUS)"
  exit 1
fi

echo "Integration tests completed."
exit 0
