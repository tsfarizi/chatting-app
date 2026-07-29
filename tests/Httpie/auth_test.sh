#!/bin/bash

BASE="http://localhost:8000"

echo "=== TEST: Register Page ==="
http GET "$BASE/register" --print=h

echo ""
echo "=== TEST: Login Page ==="
http GET "$BASE/login" --print=h

echo ""
echo "=== TEST: Register User ==="
http --form POST "$BASE/register" \
  name="Test User" \
  email="test@example.com" \
  password="Password123!" \
  password_confirmation="Password123!" \
  -c cookies.txt -v

echo ""
echo "=== TEST: Dashboard (auth required) ==="
http GET "$BASE/dashboard" -b cookies.txt -v

echo ""
echo "=== TEST: Logout ==="
http --form POST "$BASE/logout" -b cookies.txt -v

echo ""
echo "=== TEST: Login ==="
http --form POST "$BASE/login" \
  email="test@example.com" \
  password="Password123!" \
  -c cookies.txt -b cookies.txt -v

echo ""
echo "=== TEST: Dashboard after login ==="
http GET "$BASE/dashboard" -b cookies.txt -v

echo ""
echo "=== AUTH TESTS COMPLETE ==="
