#!/usr/bin/env bash
#
# Fetches pages from a running WordPress site with this theme active, and
# fails on a wrong HTTP status, a page without its header or footer, a
# missing or unexpected piece of text, WordPress's "critical error" page, or
# any PHP error, warning or notice from this theme.
#
# Usage: bin/check-render.sh <base-url> <debug-log> <pages-file>
#
# Each line of the pages file is tab-separated: the expected HTTP status, the
# path, then any number of checks. "+text" must appear in the page, and
# "!text" must not. CI uses it after installing WordPress, the newest Ipsum
# and this theme.

set -uo pipefail

if [ "$#" -ne 3 ]; then
	echo "Usage: bin/check-render.sh <base-url> <debug-log> <pages-file>" >&2
	exit 2
fi

base=${1%/}
log=$2
pages=$3
failures=0
checked=0
body=$(mktemp)
trap 'rm -f "$body"' EXIT

fail() {
	echo "Failed: $*" >&2
	failures=$((failures + 1))
}

while IFS=$'\t' read -r -a fields; do
	[ "${#fields[@]}" -ge 2 ] || continue
	status=${fields[0]}
	path=${fields[1]}
	checked=$((checked + 1))

	code=$(curl -s -o "$body" -w '%{http_code}' "$base$path")
	[ "$code" = "$status" ] || fail "$path answered $code, not $status."
	grep -qF '<header' "$body" || fail "$path has no header."
	grep -qF '<footer' "$body" || fail "$path has no footer."
	grep -qF 'There has been a critical error' "$body" && fail "$path shows WordPress's critical error page."

	for check in "${fields[@]:2}"; do
		text=${check:1}
		case "$check" in
			+*) grep -qF -- "$text" "$body" || fail "$path lacks \"$text\"." ;;
			!*) grep -qF -- "$text" "$body" && fail "$path has \"$text\", which it shouldn't." ;;
		esac
	done
done < "$pages"

if [ -f "$log" ]; then
	errors=$(grep -E 'PHP Fatal|/themes/shelterkit-theme/' "$log")
	if [ -n "$errors" ]; then
		echo "$errors" >&2
		fail "PHP logged the errors above."
	fi
fi

if [ "$failures" -gt 0 ]; then
	echo "$failures problem(s) in $checked page(s)." >&2
	exit 1
fi
echo "OK: $checked page(s) rendered as expected."
