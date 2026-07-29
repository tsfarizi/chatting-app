#!/bin/bash

BASE="http://localhost:8000"

echo "=== E2E: Full Flow ==="
echo ""

echo "1. Register User A"
http --form POST "$BASE/register" \
  name="User A" \
  email="usera@example.com" \
  password="Password123!" \
  password_confirmation="Password123!" \
  -c cookies_a.txt > /dev/null

echo "2. Register User B"
http --form POST "$BASE/register" \
  name="User B" \
  email="userb@example.com" \
  password="Password123!" \
  password_confirmation="Password123!" \
  -c cookies_b.txt > /dev/null

echo "3. User A creates conversation with User B"
http --form POST "$BASE/conversations" \
  type="private" \
  participant_email="userb@example.com" \
  -b cookies_a.txt > /dev/null

echo "4. User A sends message"
http --form POST "$BASE/conversations/1/messages" \
  content="Hello User B!" \
  -b cookies_a.txt > /dev/null

echo "5. User B lists messages"
http GET "$BASE/conversations/1/messages" \
  -b cookies_b.txt -v

echo "6. User B replies"
http --form POST "$BASE/conversations/1/messages" \
  content="Hello User A!" \
  -b cookies_b.txt > /dev/null

echo "7. User A lists messages"
http GET "$BASE/conversations/1/messages" \
  -b cookies_a.txt -v

echo ""
echo "=== E2E TEST COMPLETE ==="
