#!/bin/bash

BASE="http://localhost:8000"

echo "=== SETUP: Login User A ==="
http --form POST "$BASE/login" \
  email="usera@example.com" \
  password="Password123!" \
  -c cookies_a.txt -b cookies_a.txt > /dev/null

echo ""
echo "=== SETUP: Login User B ==="
http --form POST "$BASE/login" \
  email="userb@example.com" \
  password="Password123!" \
  -c cookies_b.txt -b cookies_b.txt > /dev/null

echo ""
echo "=== TEST: Create Conversation ==="
http --form POST "$BASE/conversations" \
  type="private" \
  participant_email="userb@example.com" \
  -b cookies_a.txt -v

echo ""
echo "=== TEST: List Conversations (User A) ==="
http GET "$BASE/conversations" -b cookies_a.txt -v

echo ""
echo "=== TEST: List Conversations (User B) ==="
http GET "$BASE/conversations" -b cookies_b.txt -v

echo ""
echo "=== CONVERSATION TESTS COMPLETE ==="
