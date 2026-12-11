#!/usr/bin/env bash
# Compares the PHP and WordPress minimums in the repository with the support
# policy from README.md (4 newest PHP minors, 3 newest WordPress majors).
#
# Writes the issue body to the file given as the first argument and exits with
# 0 when an update is needed, or 10 when the minimums are already up to date.
set -euo pipefail

PHP_WINDOW=4
WP_WINDOW=3

output="${1:?Usage: supported-versions.sh <output-file>}"
today="$(date -u +%F)"

php_releases="$(curl -fsSL --retry 3 https://endoflife.date/api/php.json)"
wp_releases="$(curl -fsSL --retry 3 https://api.wordpress.org/core/stable-check/1.0/)"

# PHP: newest released minors. Unreleased cycles (future release date) are ignored.
mapfile -t php_window < <(
  jq -r --arg today "$today" \
    '[.[] | select(.releaseDate <= $today) | .cycle] | .[]' <<<"$php_releases" |
    sort -V | tail -n "$PHP_WINDOW"
)

# WordPress: newest majors as major.minor. Betas and release candidates are ignored.
mapfile -t wp_window < <(
  jq -r 'keys[] | select(test("^[0-9]+\\.[0-9]+(\\.[0-9]+)?$"))' <<<"$wp_releases" |
    cut -d. -f1,2 | sort -uV | tail -n "$WP_WINDOW"
)

if [[ ${#php_window[@]} -ne $PHP_WINDOW || ${#wp_window[@]} -ne $WP_WINDOW ]]; then
  echo "Could not determine the supported version window." >&2
  exit 1
fi

new_php="${php_window[0]}"
new_wp="${wp_window[0]}"

current_php="$(jq -r '.require.php' composer.json | grep -oE '[0-9]+\.[0-9]+' | head -n1)"
current_wp="$(grep -oP "MINIMUM_WP_VERSION\s*=\s*'\K[0-9]+\.[0-9]+" src/Timber.php)"

php_changed=false
wp_changed=false
[[ "$(printf '%s\n%s\n' "$current_php" "$new_php" | sort -V | tail -n1)" != "$current_php" ]] && php_changed=true
[[ "$(printf '%s\n%s\n' "$current_wp" "$new_wp" | sort -V | tail -n1)" != "$current_wp" ]] && wp_changed=true

if [[ $php_changed == false && $wp_changed == false ]]; then
  echo "Minimums are up to date (PHP ${current_php}, WordPress ${current_wp})."
  exit 10
fi

join_versions() {
  local IFS=,
  echo "$*" | sed 's/,/, /g'
}

status() {
  if [[ $2 == true ]]; then
    echo "$1 → **$3**"
  else
    echo "$1 (no change)"
  fi
}

cat >"$output" <<EOF
It's December, so it's time to review the supported PHP and WordPress versions, as described in the [support policy](https://github.com/timber/timber#supported-versions).

| | Current minimum | New window | Action |
|---|---|---|---|
| PHP | ${current_php} | $(join_versions "${php_window[@]}") | $(status "${current_php}" "$php_changed" "${new_php}") |
| WordPress | ${current_wp} | $(join_versions "${wp_window[@]}") | $(status "${current_wp}" "$wp_changed" "${new_wp}") |

Detected on ${today} from [endoflife.date](https://endoflife.date/php) and the [WordPress stable check API](https://api.wordpress.org/core/stable-check/1.0/). Please verify against [php.net](https://www.php.net/supported-versions.php) and the [WordPress release archive](https://wordpress.org/download/releases/) before updating.

## Checklist

Follow the [yearly update checklist](https://github.com/timber/timber/blob/2.x/CONTRIBUTING.md#yearly-update-checklist) in CONTRIBUTING.md.

- [ ] Raise \`require.php\` in \`composer.json\` (currently \`^${current_php}\`)
- [ ] Raise \`Timber::MINIMUM_WP_VERSION\` in \`src/Timber.php\` (currently \`${current_wp}\`)
- [ ] Update the oldest PHP/WP, coverage and Twig \`use_yield\` jobs in \`.github/workflows/php-unit-tests.yml\`
- [ ] Move the experimental jobs to the next unreleased PHP version and WordPress \`trunk\`
- [ ] Update the \`PHP_VERSION\` default in \`.github/actions/setup/action.yml\`
- [ ] Update the Rector PHP level in \`rector.php\`
- [ ] Update the hard-coded WordPress minimum in \`tests/AdminTest.php\`
- [ ] Update the "Supported versions" section in \`README.md\`
- [ ] Remove workarounds for dropped versions (\`version_compare\`, \`isWordPressVersion\`, \`PHP_VERSION_ID\`, \`function_exists\` guards in \`src/\` and \`tests/\`)
- [ ] Run \`composer rector:fix\`, \`composer cs\`, \`composer analyze\` and \`composer test:all\`, and the tests against the oldest WordPress version
- [ ] Mention the raised minimums in the PR description
EOF
