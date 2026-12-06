#!/usr/bin/env bash
# Regression test: scans each sample file of tests/ with the latest target and compares the number
# of reported issues with tests/expected.txt, then checks that the analyzer's own sources are clean.
#
# Usage: tests/run.sh
set -uo pipefail
cd "$(dirname "$0")/.."

status=0
while read -r file expected; do
  actual=$(php bin/phpdd --target=8.5 "tests/$file" 2>/dev/null | sed -n 's/^Total issues: //p')
  actual=${actual:-0}
  if [ "$actual" = "$expected" ]; then
    echo "PASS tests/$file ($actual issues)"
  else
    echo "FAIL tests/$file: expected $expected issues, got $actual"
    status=1
  fi
done < tests/expected.txt

if php bin/phpdd --target=8.5 src > /dev/null 2>&1; then
  echo "PASS src (no issues)"
else
  echo "FAIL src: issues reported in the analyzer's own sources"
  status=1
fi

exit $status
