#!/bin/bash

BASE="http://localhost:8000"

echo "=== SETUP: Login ==="
http --form POST "$BASE/login" \
  email="test@example.com" \
  password="Password123!" \
  -c cookies.txt -b cookies.txt > /dev/null

echo ""
echo "=== TEST: Send Message ==="
http --form POST "$BASE/conversations/1/messages" \
  content="Hello from HTTPie!" \
  -b cookies.txt -v

echo ""
echo "=== TEST: List Messages ==="
http GET "$BASE/conversations/1/messages" -b cookies.txt -v

echo ""
echo "=== TEST: Edit Message ==="
http --form PUT "$BASE/conversations/1/messages/1" \
  content="Edited message" \
  -b cookies.txt -v

echo ""
echo "=== TEST: Delete Message ==="
http --form DELETE "$BASE/conversations/1/messages/1" \
  -b cookies.txt -v

echo ""
echo "=== MESSAGE TESTS COMPLETE ==="
