# Changelog

## [2.6.1](https://github.com/timber/timber/compare/v2.6.0...v2.6.1) (2026-12-29)


### Continuous Integration

* Add supported versions reminder workflow and script ([#3343](https://github.com/timber/timber/issues/3343)) ([b702ba4](https://github.com/timber/timber/commit/b702ba4f3dad1d3f47d2d17b2dbc3163e50f37c8))


### Miscellaneous Chores

* **deps:** bump codecov/codecov-action from 7.1.1 to 7.2.0 ([#3355](https://github.com/timber/timber/issues/3355)) ([c72e8e1](https://github.com/timber/timber/commit/c72e8e1fed8398500a4473b72373a4d4c18ae42c))
* **deps:** bump googleapis/release-please-action from 5.0.0 to 5.0.2 ([#3344](https://github.com/timber/timber/issues/3344)) ([26cfdc1](https://github.com/timber/timber/commit/26cfdc1af151f771d40f4cb7817ac0f0bb04e258))
* **deps:** bump peter-evans/create-issue-from-file from 6.0.0 to 6.1.0 ([#3345](https://github.com/timber/timber/issues/3345)) ([09eae19](https://github.com/timber/timber/commit/09eae194ca58a31f8afa59ce5e4b957dd566d6ea))
* Document supported PHP and WordPress versions and apply them for 2026 ([#3342](https://github.com/timber/timber/issues/3342)) ([291d8a0](https://github.com/timber/timber/commit/291d8a0b7b6295bf84033b8fa0ff0f78ee1fabc7))

## [2.6.0](https://github.com/timber/timber/compare/v2.5.1...v2.6.0) (2026-12-11)


### Features

* Reuse one Twig environment across renders behind an opt-in filter ([#3320](https://github.com/timber/timber/issues/3320)) ([b616982](https://github.com/timber/timber/commit/b61698262f538302a4670c37069145dbe96afb8c))


### Bug Fixes

* accept relative WebP and AVIF paths in external images ([#3308](https://github.com/timber/timber/issues/3308)) ([30b573f](https://github.com/timber/timber/commit/30b573fb5f4266179264f3c50465791ae268d8ce))
* allow null for the array ([7b05cf3](https://github.com/timber/timber/commit/7b05cf36b2678e66748897b5af922bcec6efb7b5))
* **archives:** Remove incorrect parameters from constructor documentation ([fa9f54e](https://github.com/timber/timber/commit/fa9f54e1d9fa0ce2549c2f4146382a985b43430c))
* **cache:** Avoid the is_a() deprecation on PHP 8.6 ([c7b46fc](https://github.com/timber/timber/commit/c7b46fc4ae359319dbf29f6d3a218c7af47c41ba))
* **cache:** Fix bug when site transients in site-transient cache mode were not cleared ([#3306](https://github.com/timber/timber/issues/3306)) ([585fbd1](https://github.com/timber/timber/commit/585fbd18664efad5a4c5fe9dbb113fb62bc0784b))
* **cache:** Fix cache keys to use the resolved template file ([#3305](https://github.com/timber/timber/issues/3305)) ([5bb8f28](https://github.com/timber/timber/commit/5bb8f28ff2461ff1144a61f670267b88e70483a1))
* **comment:** apply get_comment_date and get_comment_time like WordPress ([dd9cfec](https://github.com/timber/timber/commit/dd9cfec45e9a91a479a38c3dab55741f49b11145))
* compare file identity via stat, match hyphenated crops, and anchor with \z ([9a41e9c](https://github.com/timber/timber/commit/9a41e9cd046401593112043fcc76400e90638254))
* Fix bug when template data wasn’t passed to block lookup in `compile_twig_block()` ([#3299](https://github.com/timber/timber/issues/3299)) ([d1e197a](https://github.com/timber/timber/commit/d1e197ae9b1bd84776f2ed2c26dfc5fe4ca8a3c1))
* give a page count for posts_per_page -1 ([d712db9](https://github.com/timber/timber/commit/d712db9fd3b670fad8582d685130ef2bebddebda))
* **image:** Clean up after sideloading when storing a file fails ([4592e4e](https://github.com/timber/timber/commit/4592e4ea30e38044abefd6aba11f790f730d1236))
* **image:** Don't download rejected external files again ([d9d95e8](https://github.com/timber/timber/commit/d9d95e8551962d5ebe51a6e9b01a6d8710900da8))
* **image:** Find sideloaded files stored under a sanitized name ([3feae41](https://github.com/timber/timber/commit/3feae416f87e6794b73254f49f146b4889efbff0))
* **image:** Only accept binary image types when sideloading ([b1bfd7f](https://github.com/timber/timber/commit/b1bfd7f3c4497ab1bcc7aaa60c31a000cf3e2744))
* **image:** Only store images when sideloading external files ([5bde37b](https://github.com/timber/timber/commit/5bde37baee959d0fa8dd920aaccc54e6ef009a08))
* initialize $data to an empty array in Timber class methods ([7453bc0](https://github.com/timber/timber/commit/7453bc02de22df4bc613862b677af70104d91b04))
* Keep cached post content correct for pages and excerpts ([#3295](https://github.com/timber/timber/issues/3295)) ([398883f](https://github.com/timber/timber/commit/398883f55264d47927c866b61a1d5ff6a339e068))
* keep next and prev links when mid_size is 0 ([134e6e7](https://github.com/timber/timber/commit/134e6e7bd4e1b0b8a6ae1b4121564a8b743d0987))
* Keep post changes between loops and fix loop events ([#3296](https://github.com/timber/timber/issues/3296)) ([8ab496d](https://github.com/timber/timber/commit/8ab496d5d83d0fc87876b2c34196514a1377b067))
* keep source image on forced same-path conversion and anchor cleanup patterns ([efb0477](https://github.com/timber/timber/commit/efb0477bd8f324bf75f72d597ae9486fcc9d9714))
* limit hyphenated crop cleanup match to top-center and bottom-center ([af922a0](https://github.com/timber/timber/commit/af922a0eba99530a705eabcec519dc68f1e9ff68))
* **menu:** keep post_name property of custom term classes as slug ([4ac326b](https://github.com/timber/timber/commit/4ac326ba59394b1f3aa73f17c00fc4fe710008e7))
* **menu:** let current_item($depth) ignore the cached unconstrained result ([01379c7](https://github.com/timber/timber/commit/01379c7d5ce039111f6f4fb6fddae3aa2adff990))
* **menu:** only skip the undefined post_name read on post type objects ([b526d88](https://github.com/timber/timber/commit/b526d882668c86f89025318786e1ad7d5f8d2694))
* **menu:** read MenuItem slug from post objects only ([009981a](https://github.com/timber/timber/commit/009981a185c4faa43d8c032d68f83b9227259806))
* **pagination:** give a page count for nopaging queries ([6d3b25a](https://github.com/timber/timber/commit/6d3b25a3c1e326679ad3786e14ec559ae0f65bba))
* place list filter separators by position, not key ([c1359ae](https://github.com/timber/timber/commit/c1359ae3f30507b890ef894e360bd87238f2e569))
* **post:** Fix missing paragraph closing tag in excerpts and add excerpt end once when `strip` is `false` ([#3301](https://github.com/timber/timber/issues/3301)) ([3a4e003](https://github.com/timber/timber/commit/3a4e0034ad064c05fe1b9500285fd92ab6e63554))
* **post:** Keep `next(true)` and `prev(true)` in the same category ([#3300](https://github.com/timber/timber/issues/3300)) ([6b03b27](https://github.com/timber/timber/commit/6b03b270983fe3d924030ccbc1097c80b5e7d6bf))
* **post:** pass WordPress format arguments to date and time filters ([00da76d](https://github.com/timber/timber/commit/00da76d03c0debcbc76c1f1f5a84f9812db0ada9))
* **post:** pass WP_Post to get_the_date and get_the_time filters ([c67c41d](https://github.com/timber/timber/commit/c67c41de36a165c31478765873cd33dd008a8943))
* **posts:** Apply the same visibility rules to slug lookups ([8e4f563](https://github.com/timber/timber/commit/8e4f563037681cfc0799ba2f20248f7aabc1c65c))
* **posts:** Escape post types in the title lookup of Timber::get_post_by() ([3358396](https://github.com/timber/timber/commit/3358396a740494594cca180bad5a46d198775d00))
* **posts:** Use the inherit status for attachments in Timber::get_post_by() ([3e35d20](https://github.com/timber/timber/commit/3e35d204806eccbee1fb99b46a6192b33bf47351))
* **posts:** Use WP_Query for title lookups in Timber::get_post_by() ([50ba4d0](https://github.com/timber/timber/commit/50ba4d05b23c4eb276b281eaf2624671f4326f57))
* Resolve a site slug in Timber\Site on multisite ([6adcfd9](https://github.com/timber/timber/commit/6adcfd90edb93ba333365b3e6e923dcb4424bb08))
* return null dimensions for a file that is not an image ([844c45b](https://github.com/timber/timber/commit/844c45b705965ccc54efc972f9a6bc4574b8a14e))
* return null dimensions for an SVG with no readable size ([67a54fc](https://github.com/timber/timber/commit/67a54fcd7d246562cccc515501e15f420ac87663))
* **site:** fall back to the current site for an unknown site ID ([ee68f37](https://github.com/timber/timber/commit/ee68f37f80df04d09849a31f74a2bb56ee21f1a1))
* support Twig's use_yield option ([#3252](https://github.com/timber/timber/issues/3252)) ([25decd5](https://github.com/timber/timber/commit/25decd5d9cffad8bad9bf96099fb7e17ffd7901e))
* **terms:** Fix string-only term query arguments ([#3293](https://github.com/timber/timber/issues/3293)) ([2d0c96c](https://github.com/timber/timber/commit/2d0c96c387ce83875791311015e825d4c59293f4))
* **tests:** update ticket reference in PostTypeTest for testNonExistentPostType ([d59e202](https://github.com/timber/timber/commit/d59e202ab15afd43b7fc349d9b149642de8ada62))
* Use `XMLReader` to read SVG dimensions instead of `simplexml_load_file()` ([#3290](https://github.com/timber/timber/issues/3290)) ([9b3de4d](https://github.com/timber/timber/commit/9b3de4dbe73db336f083fcc99c8b9c06def78b2d))
* use the uploads URL for cached sideloaded images ([20507af](https://github.com/timber/timber/commit/20507af0d36cbca5d3f11a523cff4eda11a17abd))
* **wpml:** leave the URL untouched when the language code is empty ([5ec24b9](https://github.com/timber/timber/commit/5ec24b95e42edb0547d2dc9743d834c914fbd19a))
* **wpml:** still strip the language code before a query string or fragment ([fc60135](https://github.com/timber/timber/commit/fc6013522351de0578db17253d5dd7bba2ea0ff2))
* **wpml:** strip the language code only as a whole path segment ([fe949aa](https://github.com/timber/timber/commit/fe949aa057a1e9d5ed0c19b4c7692b21cd0d7926))


### Performance Improvements

* **cache:** Stop sweeping expired transients on every cache miss ([#3298](https://github.com/timber/timber/issues/3298)) ([18b2f7d](https://github.com/timber/timber/commit/18b2f7d3d15a1a98338dfd17596ee16c2d9504f6))
* skip args in get_calling_script_file backtrace ([adaab06](https://github.com/timber/timber/commit/adaab061c433808ea806666ce346b6750561504f))


### Reverts

* update PHP coding standards workflow to include cs2pr for output formatting ([45b1708](https://github.com/timber/timber/commit/45b17081079e4312e6872dbf305f48c07923ecbf))


### Code Refactoring

* **menu:** explain why slug() only uses ?? on post type objects ([cf46038](https://github.com/timber/timber/commit/cf460388a5f71ba41e67f405845718b4771079a5))
* **menu:** return early from current_item() for depth-limited calls ([3b68699](https://github.com/timber/timber/commit/3b6869904d952d33226fafbea29a95fa10d69fe2))


### Tests

* cover the list filter with a data provider ([6d1ec23](https://github.com/timber/timber/commit/6d1ec2344fbf403698ffe1b5056c66fa078917b5))
* **image:** Cover hyphenated resize crops in generated files cleanup ([9aa160a](https://github.com/timber/timber/commit/9aa160ae1650d5fbbcc90cc45bba5bbf668cafb0))
* **image:** Fake external downloads in sideload tests ([87b5949](https://github.com/timber/timber/commit/87b59498e60e237b617e01091d6b3871a84498a4))
* **image:** fix flaky testReplacedImage caused by uploads leakage ([615b48e](https://github.com/timber/timber/commit/615b48ee649a9e779adcfb790af0eeb4d6b1164e))
* match wp_kses_post behavior across WordPress versions ([#3321](https://github.com/timber/timber/issues/3321)) ([42c665d](https://github.com/timber/timber/commit/42c665dda081a705fb60b7b4be3c8980358328e5))
* **menu:** assert the archive item slug without a custom error handler ([c8e2105](https://github.com/timber/timber/commit/c8e2105c5f4c1e5de8fc6a4b42b402c4c12a400d))
* **menu:** cover a depth-limited current_item() call made before the unconstrained one ([ab62b03](https://github.com/timber/timber/commit/ab62b03684ee3732ba77db2c4e8d54b8d025242b))
* **pagination:** pin next and prev at the edges ([9bbd474](https://github.com/timber/timber/commit/9bbd4744bb9188d51ef0b0cb12b4cc0c1cf42082))
* **posts:** Add a positive control to the get_post_by() escaping test ([e16adec](https://github.com/timber/timber/commit/e16adec3486a86a84d8541855bf81e2a5d96f585))
* **posts:** Check that get_post_by() excludes other post types ([c1569e8](https://github.com/timber/timber/commit/c1569e881eca5b7337596654e8fca51cda172519))
* **site:** make the site slug test independent of the install mode ([bee5cde](https://github.com/timber/timber/commit/bee5cde1b3730cffb824f4110a70f36f70d15062))
* start attachment tests from an empty uploads month ([#3297](https://github.com/timber/timber/issues/3297)) ([bf529d6](https://github.com/timber/timber/commit/bf529d67df0b87cf415c2a4eec80b756143c3fae))
* use the committed PDF fixture for the not-an-image case ([e3ff171](https://github.com/timber/timber/commit/e3ff1719b46c1c88c1fce3e49ad60e9d78ef89e1))
* **wpml:** state the language code the segment cases rely on ([dfc38cf](https://github.com/timber/timber/commit/dfc38cfcf8f6a2fe93f9ee673c70fb7f2e013252))


### Documentation

* add Timber Rings to the related and official projects ([#3324](https://github.com/timber/timber/issues/3324)) ([4e161ab](https://github.com/timber/timber/commit/4e161ab4d64f2943239b9b8bbccaea0216917824))
* Fix broken links reported by the link checker ([#3339](https://github.com/timber/timber/issues/3339)) ([27c761b](https://github.com/timber/timber/commit/27c761beb109250d2f4cba91a149120210891d3f))
* **image:** Document $force for same-format conversions ([660d120](https://github.com/timber/timber/commit/660d120e018137e9bb721f2dc8701c49981f4a82))
* point to Awesome Timber for related projects ([7881f14](https://github.com/timber/timber/commit/7881f14016acf18a25f8e5c163779a0aad82de14))
* remove the helpful links written for Timber 1 ([fda6676](https://github.com/timber/timber/commit/fda667689175f68fa1857911526aca6a7ec7ace6))
* **template-locations:** Add example for Drupal-style Single-Directory Component (SDC) path loading or other mapping ([#3278](https://github.com/timber/timber/issues/3278)) ([c653435](https://github.com/timber/timber/commit/c653435f70896a240928faa388ad8f0395fe4c58))
* Update docs about supported Timber versions and update Security Guidelines ([#3289](https://github.com/timber/timber/issues/3289)) ([9ef87ce](https://github.com/timber/timber/commit/9ef87ce6b87292b216ee658de4ce316bd5dc280e))


### Continuous Integration

* add PHP 8.6 as an experimental job ([0281b39](https://github.com/timber/timber/commit/0281b3937be48ed71093a85026190964859fa539))
* Convert the ECS report to checkstyle for cs2pr ([7937169](https://github.com/timber/timber/commit/79371698044598af3151fe045ee774e8b684a314))
* Detect PHP versions with typisttech/php-matrix-action ([b83b17f](https://github.com/timber/timber/commit/b83b17fe0003b2269635e627522133122d00007f))
* fix ECS coding standards workflow (checkstyle format removed) ([e57880a](https://github.com/timber/timber/commit/e57880a3f3ffe53f125d60416bc740a248b1f4f9))
* Keep ECS on its PHP engine so the JSON report stays parseable ([#3323](https://github.com/timber/timber/issues/3323)) ([fd8481c](https://github.com/timber/timber/commit/fd8481c35c9f529ccb7922d2c94cf75171f89e61))
* move api surface analysis to the pull_request workflow for 2.0 ([e1d7fe4](https://github.com/timber/timber/commit/e1d7fe42673e913a36bb764bb4171b3fdc277548))
* Run PHPStan on the whole codebase ([49c078d](https://github.com/timber/timber/commit/49c078d5ed2ee9618f765ff9e0d8b03a9e9843ca))
* surface public API changes on pull requests ([dfd0f2e](https://github.com/timber/timber/commit/dfd0f2e76fbf3a81bf793f8e9126f2eb04f2c98d))


### Miscellaneous Chores

* **cs:** apply codestyle fixes (rector/phpstan cleanup) ([a331080](https://github.com/timber/timber/commit/a3310807cb23f6e94c4a7b11dab4540d450c0a37))
* **deps:** bump actions/checkout from 6.0.2 to 6.0.3 ([#3270](https://github.com/timber/timber/issues/3270)) ([4a691a5](https://github.com/timber/timber/commit/4a691a5a00db2642e7e5bfc1015ddaafa5462e3a))
* **deps:** bump actions/checkout from 6.0.3 to 7.0.1 ([#3280](https://github.com/timber/timber/issues/3280)) ([67a11cd](https://github.com/timber/timber/commit/67a11cd58be90b6801299d4cf72b75bca3a27c4b))
* **deps:** bump codecov/codecov-action from 6.0.1 to 7.0.0 ([e5b8048](https://github.com/timber/timber/commit/e5b80489235c472ddef265ae81d3d8c3c792adb4))
* **deps:** bump codecov/codecov-action from 7.0.0 to 7.1.1 ([#3291](https://github.com/timber/timber/issues/3291)) ([c9f815a](https://github.com/timber/timber/commit/c9f815a7df03c129c9187b282e6d1ff0170c7dac))
* **deps:** bump composer/api-surface-check from 1.0.1 to 2.0.0 ([c5d2a68](https://github.com/timber/timber/commit/c5d2a68e339e2e03a30c99c59f7ca3826a13db46))
* **deps:** bump coverallsapp/github-action from 2.3.7 to 2.3.8 ([#3281](https://github.com/timber/timber/issues/3281)) ([67fbfa7](https://github.com/timber/timber/commit/67fbfa71ecfb19629a86f65d36eac105e8d8413f))
* **deps:** bump lycheeverse/lychee-action from 2.8.0 to 2.9.0 ([#3279](https://github.com/timber/timber/issues/3279)) ([8e5fe90](https://github.com/timber/timber/commit/8e5fe902c801db5bbd95b24c529abdb6695b6ff9))
* **deps:** bump ramsey/composer-install ([#3276](https://github.com/timber/timber/issues/3276)) ([bc1298f](https://github.com/timber/timber/commit/bc1298fdb842903337ca550ce91710b99b9c265f))
* **deps:** bump shivammathur/setup-php from 2.37.1 to 2.37.2 ([c53725c](https://github.com/timber/timber/commit/c53725c2a0f56f1a87e721e33b5931169e131e50))
* **deps:** bump shivammathur/setup-php from 2.37.2 to 2.40.0 ([#3316](https://github.com/timber/timber/issues/3316)) ([3ef44e1](https://github.com/timber/timber/commit/3ef44e1980fd9d1047195a204c53fb51a75297de))
* Fix Rector ruleset to use composer based set ([#3283](https://github.com/timber/timber/issues/3283)) ([099dec4](https://github.com/timber/timber/commit/099dec441370552148acf949010db7ae86ef2037))
* Remove docblocks for comment date and time ([ba5bbf7](https://github.com/timber/timber/commit/ba5bbf7c4ccb39111dad08a58b92ed0c4b65c3c9))
* run phpcs ([282285c](https://github.com/timber/timber/commit/282285c3fb19be10ad8f71090ebd4e43c86f958b))
* update author email addresses in composer.json ([9a257a3](https://github.com/timber/timber/commit/9a257a3dc5caabba75132af53d41f71d0d75190c))
* Update maintainer info ([#3327](https://github.com/timber/timber/issues/3327)) ([2a5edaa](https://github.com/timber/timber/commit/2a5edaaecbf624d753ecdea5b39b5a8d96b756b9))

## [2.5.1](https://github.com/timber/timber/compare/v2.5.0...v2.5.1) (2026-05-29)


### Bug Fixes

* Fix bug with WP version notice in admin ([#3264](https://github.com/timber/timber/issues/3264)) ([5a26a21](https://github.com/timber/timber/commit/5a26a21ce0beaa2f2604aef2fd2db646a2c161cd))


### Miscellaneous Chores

* update .gitattributes to exclude phpstan.neon.dist and typos.toml from dist ([3a226cf](https://github.com/timber/timber/commit/3a226cffae5a0e3305202fc511a17d394cafe02e))

## [2.5.0](https://github.com/timber/timber/compare/v2.4.1...v2.5.0) (2026-05-29)


### Features

* Add post excerpt content filter ([#3247](https://github.com/timber/timber/issues/3247)) ([a8aa17e](https://github.com/timber/timber/commit/a8aa17e7a363025eb59f58561282e8d1cf4568a1))


### Bug Fixes

* bump twig/twig to ^3.27 for sandbox security fixes ([112d369](https://github.com/timber/timber/commit/112d369e6877a3746271e9523d87fd01ef6ae466))
* correct indentation in core.php ([b8e0e77](https://github.com/timber/timber/commit/b8e0e779bcc0bf697e7010c1570a7046fac936f8))
* switch version property to constant and mark old property as deprecated ([971a38b](https://github.com/timber/timber/commit/971a38b46dfa3255be780052d8c76112eccbe3c1))


### Code Refactoring

* **admin:** extract MINIMUM_WP_VERSION constant and simplify notice ([79c4813](https://github.com/timber/timber/commit/79c481320eb478b492f8b2a45e0cd28149b7dc62))


### Tests

* **cache:** drop vestigial sleep(1) in twig cache tests ([bbe859a](https://github.com/timber/timber/commit/bbe859a10bdfa419375b4a7ee14a4a650d5cb421))
* **cache:** replace sleep() with manual transient expiry ([03d6a6e](https://github.com/timber/timber/commit/03d6a6e172f1baac2704374de4df01c90a689d4c))
* **helper:** use usleep(50ms) instead of sleep(1) in testTimers ([95949ff](https://github.com/timber/timber/commit/95949ff0c4e378339d3dda6fe52b12eb5d1f015b))
* **main:** trim testGetPostsInLoop fixture to loop length ([bc023c1](https://github.com/timber/timber/commit/bc023c196522a6fc787455db1f689c27b1959228))
* **pagination:** reduce fixture sizes via WithOption posts_per_page=2 ([1d49c5b](https://github.com/timber/timber/commit/1d49c5bf439cb293fa86109e8617f0b5bc8526cd))
* **pagination:** reduce testPaginationEndLimits fixture cost ([34631bc](https://github.com/timber/timber/commit/34631bc3d0a5daba1c046751d92ca79e120562a4))
* **post-query:** cut fixture sizes via method-level WithOption ([0894595](https://github.com/timber/timber/commit/0894595174ad37e611465d1f5f3e599d7c7f5a09))
* stop custom-upload-dir tests leaking into random-order runs ([c62f138](https://github.com/timber/timber/commit/c62f138941ddb4ab244884349728eb95bf524cba))


### Continuous Integration

* harden GitHub Actions workflows ([43d0b89](https://github.com/timber/timber/commit/43d0b8918d6e89c45eca292348bfca8788908324))
* update composer PHP versions action to v2.1.0 ([dadab84](https://github.com/timber/timber/commit/dadab8469dcf6de755b0c15330af126dcba49e62))


### Miscellaneous Chores

* bump minimum WordPress version to 6.4 ([1333635](https://github.com/timber/timber/commit/1333635dc4bf15b3dc9ec80984315c8e6502875d))
* **deps:** bump shivammathur/setup-php ([#3257](https://github.com/timber/timber/issues/3257)) ([b5f545f](https://github.com/timber/timber/commit/b5f545f94d9b1c51a331841e68ead10c8e7e91b1))
* **deps:** bump tj-actions/changed-files from 47.0.0 to 47.0.6 ([e8f79dd](https://github.com/timber/timber/commit/e8f79ddd146c001691fe64f59e3d2f0a0ac054a6))
* remove phpcs.xml configuration file ([767d0b4](https://github.com/timber/timber/commit/767d0b4f91dc13451afcc10fcc06655201aa7825))
* update deprecation notice version ([fe9e33e](https://github.com/timber/timber/commit/fe9e33e8c7e0706b873a653dbd011d9716ac9096))
* update method references to use class name directly ([#3262](https://github.com/timber/timber/issues/3262)) ([b24cf4c](https://github.com/timber/timber/commit/b24cf4cbb0f43337e0fae6bbe62ae59db3e42ed9))
* update minimum WordPress version to 6.8.0 in tests and Timber class ([7947b63](https://github.com/timber/timber/commit/7947b631ad8d1efe858e778d6fc1b348419f8b9b))

## [2.4.1](https://github.com/timber/timber/compare/v2.4.0...v2.4.1) (2026-05-20)


### Bug Fixes

* **deps:** bump twig/twig to ^3.26 to address security advisories ([a66aa85](https://github.com/timber/timber/commit/a66aa855ff6d1c718e0fc04b6ac5edcbba4b3faa))
* **deps:** update twig/cache-extra to ^3.21 for compatibility ([6f554f9](https://github.com/timber/timber/commit/6f554f91c6cb84d106cd15ba8f4cb77df7968910))
* Fix regression bug when Timber would access empty properties in Twig ([#3249](https://github.com/timber/timber/issues/3249)) ([22eecab](https://github.com/timber/timber/commit/22eecab1bf58fe64c3fa7ecf019fd14a16223977))
* **tests:** update image test to prevent race conditions ([#3243](https://github.com/timber/timber/issues/3243)) ([5fce361](https://github.com/timber/timber/commit/5fce3616b5a443419f6963d1a84e05cb77da35a3))


### Documentation

* Fix spelling error in README ([#3241](https://github.com/timber/timber/issues/3241)) ([b25f32c](https://github.com/timber/timber/commit/b25f32cbeacd0f2dfeb4185787493bf82dba74c1))
* Fix two relative links in DocBlocks ([#3242](https://github.com/timber/timber/issues/3242)) ([0b0c0a4](https://github.com/timber/timber/commit/0b0c0a420339a8ab9867b33141f241273f8e2ede))


### Continuous Integration

* Temporarily disable insecure-package block for Composer installation ([93a20a1](https://github.com/timber/timber/commit/93a20a1e8bf8ffccf8f42d8f6c8df14d8bbc3a05))


### Miscellaneous Chores

* clean up .gitignore by removing unnecessary entries and reordering sections ([1c1adeb](https://github.com/timber/timber/commit/1c1adeb707bd637c63f07d58c5eab1ced3fb29d5))
* **deps:** bump googleapis/release-please-action from 4 to 5 ([#3244](https://github.com/timber/timber/issues/3244)) ([43c4e49](https://github.com/timber/timber/commit/43c4e4964b11d2ce6020b14bc77759dfda71de79))
* Remove Conductor workflow ([e2a2cf4](https://github.com/timber/timber/commit/e2a2cf485f838a3d7fdb71850a45d7c3fffac7a6))

## [2.4.0](https://github.com/timber/timber/compare/v2.3.3...v2.4.0) (2026-04-17)


### Features

* Add ancestors method to Timber\Post ([#3158](https://github.com/timber/timber/issues/3158)) ([a4e02a9](https://github.com/timber/timber/commit/a4e02a9f77abdfe54f7bde2e02010db8e2778174))
* Add merge/group option for `Timber::get_terms()` ([#3213](https://github.com/timber/timber/issues/3213)) ([d493b19](https://github.com/timber/timber/commit/d493b1999915ea5fad9c204377c7ccee65f71743))
* Add missing class properties to core entities ([#3198](https://github.com/timber/timber/issues/3198)) ([389f0ed](https://github.com/timber/timber/commit/389f0ed6a8b50c61c060734ea627ce853a28f8d7))
* Add PostQuery::terms() to get terms scoped to the current query ([#3234](https://github.com/timber/timber/issues/3234)) ([f25f6ab](https://github.com/timber/timber/commit/f25f6ab1f3b64f4c310076c17b6857708e511e18))
* Add support for Twig Blocks ([#3236](https://github.com/timber/timber/issues/3236)) ([c41dffa](https://github.com/timber/timber/commit/c41dffa64a788c8ef309b83870970d537d5f1f6e))


### Bug Fixes

* "Fix content cache poisoning when excerpt() is called first ([#3208](https://github.com/timber/timber/issues/3208)) ([93e65ab](https://github.com/timber/timber/commit/93e65abf22ef12bc05ebd596becbd49c77eb4c04))
* **docs:** Fix classname for `Timber\Helper` in performance docs ([#3156](https://github.com/timber/timber/issues/3156)) ([1798ba9](https://github.com/timber/timber/commit/1798ba98c5b92e841bcce41e43e3e1c9ce061f48))
* Fix bug in image letterboxing when transparent background was converted to black ([#3233](https://github.com/timber/timber/issues/3233)) ([a9d62e8](https://github.com/timber/timber/commit/a9d62e8f9ef8ed2ae50d7bbf667b0266bba5be58))
* Fix bug when image resize with invalid input causes a fatal error ([#3235](https://github.com/timber/timber/issues/3235)) ([b66b208](https://github.com/timber/timber/commit/b66b208a924a39dba908dc5f7f5570f22db5b84e))
* Fix bug with transient cache expiration ([#3220](https://github.com/timber/timber/issues/3220)) ([091e60e](https://github.com/timber/timber/commit/091e60e935e90ba71fc9a1615a2aa7a5788b449f))
* Fix context stacking issue with `Timber\Site::switch_to_blog()` in multisite environment ([#3223](https://github.com/timber/timber/issues/3223)) ([1ff183b](https://github.com/timber/timber/commit/1ff183b91c666d0c5addac6f2b4e61063cb7badd))
* fix empty $params returning timber object ([#3179](https://github.com/timber/timber/issues/3179)) ([e732609](https://github.com/timber/timber/commit/e73260942bcb1e02428304795f6522304b29edf5))
* Fix timezone bug when transforming ACF date fields ([#3163](https://github.com/timber/timber/issues/3163)) ([513fc62](https://github.com/timber/timber/commit/513fc62fb70e7c57d388a954057ca4dffe34c7f5))
* Improve performance for reading attachment image dimensions ([#3232](https://github.com/timber/timber/issues/3232)) ([6b76d75](https://github.com/timber/timber/commit/6b76d75b8c5690ed24e2ed7f7f8a862e930f108b))
* Letterbox with transparent bg ([#3201](https://github.com/timber/timber/issues/3201)) ([22b2d51](https://github.com/timber/timber/commit/22b2d51dce313a2c736f6e5664e8ab592e50dce9))
* PHP 8.5 `null` index deprecations ([86a6b44](https://github.com/timber/timber/commit/86a6b4403ebd540749cdac170f28bd82b2724c23))
* Prevent PostsIterator from resetting the post global in the admin ([#3117](https://github.com/timber/timber/issues/3117)) ([9f14d48](https://github.com/timber/timber/commit/9f14d48382c4335267d3b04abba175bb3f7827a2))
* Refactor ACF transform hooks ([279e932](https://github.com/timber/timber/commit/279e9320ea7f852aa7cfc7290915dfd606c1e49b))
* update lint script to exclude 'tmp' directory ([a28a34d](https://github.com/timber/timber/commit/a28a34d5a665400ff4b8e8342feda7466450a249))
* Update static analysis workflow to correctly handle changed files ([533181b](https://github.com/timber/timber/commit/533181b8d1d0beb7b420c8f7dd26046847310d0f))


### Tests

* Add callable test for `timber/menu/classmap` ([f724acf](https://github.com/timber/timber/commit/f724acf6bbdbd9223b90c989ab104a6f1f87f74e))
* Enhance test suite idempotency ([b9d8260](https://github.com/timber/timber/commit/b9d8260fb5544cb02094f160dc56cfbc05bece4d))
* Fix ancestors post tests ([c49cd8f](https://github.com/timber/timber/commit/c49cd8fc2f66baf34958a305b5bffcc128b6e8dd))
* Fix issue with image test that sets a constant ([#3181](https://github.com/timber/timber/issues/3181)) ([6ae6e2a](https://github.com/timber/timber/commit/6ae6e2af88ef08ef68aabf82b7e1058d3a6ed038))
* Fix PHP 8.5 deprecation notice ([8d2788e](https://github.com/timber/timber/commit/8d2788e392d9c08c7e32018d3c3e78d879887a4d))
* Fix test pollution and WP 7.0 compatibility in test suite ([7ff0b73](https://github.com/timber/timber/commit/7ff0b73e51736988331f00cf5ea192ffb21ff726))
* Fix TimberWidgetsTest with sidebar registration and widget setup methods ([#3239](https://github.com/timber/timber/issues/3239)) ([3084850](https://github.com/timber/timber/commit/3084850b74aee0db6563cd5cce165e158c251351))
* Modernize test suite with PHPUnit 11.5+/12 and Mantle Testkit ([c854758](https://github.com/timber/timber/commit/c854758e72b9b5a3bb8b453c2f3301eb1008c14c))
* Refactor menu tests to use static factory methods for term and post creation ([1e4e027](https://github.com/timber/timber/commit/1e4e0277bbc7e9e8bd44f6fe4f3fa621943448a0))
* Update ACF field keys to ensure uniqueness ([a38fa40](https://github.com/timber/timber/commit/a38fa408069a5435ae34ea92161f05d5fd9edec8))
* Update ACF field names for consistency and clarity ([80b7986](https://github.com/timber/timber/commit/80b7986eab5e467ada518c7d6e15ed6beebde156))
* Update tests for improved idempotency and accuracy in post queries ([bd3eb80](https://github.com/timber/timber/commit/bd3eb8007e72abc55b4af1681d32888446ce65a9))
* Update tests to prevent auto-marking of current menu items ([fd7920f](https://github.com/timber/timber/commit/fd7920f7bd229a998726721470cbe337f046f54c))
* Update WPMLTest to use dynamic menu values ([251c505](https://github.com/timber/timber/commit/251c5059e61d7978048e41c829ee578c07f42df0))


### Documentation

* Expand documentation for available Twig functions and filters ([#3194](https://github.com/timber/timber/issues/3194)) ([75145db](https://github.com/timber/timber/commit/75145db88dbb37d62142a1187434e924cad7fb0e))
* fix docblock example of Site::__call() ([#3185](https://github.com/timber/timber/issues/3185)) ([9003468](https://github.com/timber/timber/commit/9003468dc19ba332e6ea483aedd1960b303a7f4b))
* Fix wrong use of apply_filters() instead of add_filter() in Performance Guide ([#3229](https://github.com/timber/timber/issues/3229)) ([a29dfc0](https://github.com/timber/timber/commit/a29dfc0034d84098c08d647f23ec81663fc09300))
* Update links in documentation and fix spelling mistakes ([#3238](https://github.com/timber/timber/issues/3238)) ([5af4b84](https://github.com/timber/timber/commit/5af4b84004b3967cdb76a8dee87a9e5d338403f1))
* WooCommerce guide - tease-product.twig fix ([#3199](https://github.com/timber/timber/issues/3199)) ([9a7d411](https://github.com/timber/timber/commit/9a7d41124ca1f7491b2f0cc2529b757eb5885470))


### Continuous Integration

* Bump Conductor PHP version ([21f7794](https://github.com/timber/timber/commit/21f7794f38b26cb7834e2a4617585be1becf8ddb))
* Update default PHP version to 8.2 in setup action ([e052190](https://github.com/timber/timber/commit/e0521907c025b56de881b3dafc7833f246644261))
* Update PHP/WP test versions ([98b010f](https://github.com/timber/timber/commit/98b010fb7485e8412d7cbbb5d885dc2d21200d8c))
* Upgrade Composer install action to version 4 ([#3215](https://github.com/timber/timber/issues/3215)) ([967541e](https://github.com/timber/timber/commit/967541e931ec7372827a4376bfeb2a08e7716681))


### Styles

* Fix coding style and rector issues ([#3164](https://github.com/timber/timber/issues/3164)) ([6ae23b1](https://github.com/timber/timber/commit/6ae23b1a24c1ec79a6db0e9ed6ae9776e5a2dad3))


### Miscellaneous Chores

* **deps-dev:** bump league/commonmark from 2.8.0 to 2.8.1 ([#3207](https://github.com/timber/timber/issues/3207)) ([93f8ece](https://github.com/timber/timber/commit/93f8ece1b02282898eeec4989fc2c40a28638252))
* **deps-dev:** bump symfony/process from 7.4.3 to 7.4.5 ([#3187](https://github.com/timber/timber/issues/3187)) ([c81733b](https://github.com/timber/timber/commit/c81733b23a4d84d900c4b97264270d19203576b8))
* **deps:** bump actions/checkout from 4 to 6 ([f1efafd](https://github.com/timber/timber/commit/f1efafd67ad4bc7715c2708bbe9ddb0a81d631cb))
* **deps:** bump actions/checkout from 5 to 6 ([#3160](https://github.com/timber/timber/issues/3160)) ([4d6b9a6](https://github.com/timber/timber/commit/4d6b9a6986366dc7fb6e41ec301bc5c6ff255536))
* **deps:** bump codecov/codecov-action from 5 to 6 ([#3224](https://github.com/timber/timber/issues/3224)) ([abb44ac](https://github.com/timber/timber/commit/abb44ac53f962c8a797238dc64b16f170809a6c4))
* **deps:** bump lycheeverse/lychee-action from 2.6.1 to 2.7.0 ([#3157](https://github.com/timber/timber/issues/3157)) ([4f7bde4](https://github.com/timber/timber/commit/4f7bde4b9580652274d259b5c514e0cad5394ea9))
* **deps:** bump lycheeverse/lychee-action from 2.7.0 to 2.8.0 ([#3205](https://github.com/timber/timber/issues/3205)) ([b64b67a](https://github.com/timber/timber/commit/b64b67a503574a47a03361a54f09b83501ef3d77))
* **deps:** bump peter-evans/create-issue-from-file from 5 to 6 ([#3154](https://github.com/timber/timber/issues/3154)) ([1bfd169](https://github.com/timber/timber/commit/1bfd169533393cbc169bbfd72a814089cbd911ac))
* **deps:** bump ramsey/composer-install from 3 to 4 ([#3214](https://github.com/timber/timber/issues/3214)) ([944c871](https://github.com/timber/timber/commit/944c871a1e0c2ecc544a981edb47e10733ff1d2b))
* **deps:** bump WyriHaximus/github-action-composer-php-versions-in-range ([#3225](https://github.com/timber/timber/issues/3225)) ([d31a521](https://github.com/timber/timber/commit/d31a521b866c3e869c2f558c6a1819d2e093ac62))
* **deps:** Update Composer dependencies ([#3165](https://github.com/timber/timber/issues/3165)) ([31c78f9](https://github.com/timber/timber/commit/31c78f9ee73952d9b7eebd749633f2fc71e15cb6))
* **deps:** update content-hash and bump easy-coding-standard to version 13.0.4 ([c451ded](https://github.com/timber/timber/commit/c451dedf1efc63c9c12c1504e8a37c8806d805f1))
* **deps:** update mantle-framework dependencies to version 1.16 ([e752c14](https://github.com/timber/timber/commit/e752c146474bf2945d938d5ef07c8fd9a5dedf0b))
* Final code quality improvements before release ([#3237](https://github.com/timber/timber/issues/3237)) ([966873e](https://github.com/timber/timber/commit/966873e1f353d47189ab7b9c3797a11b7c1843ab))
* final dependency update and rector fix ([a76daed](https://github.com/timber/timber/commit/a76daed63ae4ddef2fe73dea413c1390109fb693))
* remove deprecated escaper functions and streamline escaper setup ([#3193](https://github.com/timber/timber/issues/3193)) ([072b4fa](https://github.com/timber/timber/commit/072b4fa0b88cc69423df49004b6048e3d2d71794))
* Update changelog sections in release configuration ([223d674](https://github.com/timber/timber/commit/223d67420a2d0a399173fac57fe395e986ffaeca))
* Update CODEOWNERS ([#3166](https://github.com/timber/timber/issues/3166)) ([aa38e98](https://github.com/timber/timber/commit/aa38e984b5b21974ac8790d698c10cfe2914b60c))
* update README badges for Codecov and remove Coveralls and Scrutinizer links ([d89bff9](https://github.com/timber/timber/commit/d89bff9560a257c35a24eac0f4870da6a8d26f31))

## [2.3.3](https://github.com/timber/timber/compare/v2.3.2...v2.3.3) (2025-09-17)


### Bug Fixes

* Fix deprecation notice in `trim_words` method when `null` is passed. ([#3131](https://github.com/timber/timber/issues/3131)) ([78d928d](https://github.com/timber/timber/commit/78d928d792af7113bc032b96571ce8560a366e9c))
* Fix incorrect ACF user filter ([#3121](https://github.com/timber/timber/issues/3121)) ([6f0a6dd](https://github.com/timber/timber/commit/6f0a6dd0bc24cee4468f16e374c590401be13492))
* Make sure Post(s) exists before we call setup() ([#3114](https://github.com/timber/timber/issues/3114)) ([54cf691](https://github.com/timber/timber/commit/54cf69191a4a1a50089da8f244972203a780ec68))
* Prevent ValueError for faulty or empty sideloaded image URLs ([#3125](https://github.com/timber/timber/issues/3125)) ([c2accc4](https://github.com/timber/timber/commit/c2accc44fee762adce061696ab3dea5050d9ff9e))
* Update Helper::deprecated to use E_USER_DEPRECATED instead of the default E_USER_NOTICE ([#3113](https://github.com/timber/timber/issues/3113)) ([3cabe81](https://github.com/timber/timber/commit/3cabe81be179b943a709648a9bb1e5113bc4de2e))


### Miscellaneous Chores

* commit composer.lock file ([#3119](https://github.com/timber/timber/issues/3119)) ([e974e25](https://github.com/timber/timber/commit/e974e252851af262426319aca4991fb09afbe6b1))
* **deps:** bump actions/checkout from 4 to 5 ([#3134](https://github.com/timber/timber/issues/3134)) ([97ad233](https://github.com/timber/timber/commit/97ad2339dfe3c2c21a9bdf124d721c3b82a1a42c))
* **deps:** bump lycheeverse/lychee-action from 2.2.0 to 2.4.1 ([#3108](https://github.com/timber/timber/issues/3108)) ([edbd398](https://github.com/timber/timber/commit/edbd39809fb2d47390744cdff432b16b16950f78))
* **deps:** bump lycheeverse/lychee-action from 2.4.1 to 2.5.0 ([#3133](https://github.com/timber/timber/issues/3133)) ([ffe9901](https://github.com/timber/timber/commit/ffe9901580d4aba1bfe2398a6d7c5e4b3f7f6f44))
* **deps:** bump lycheeverse/lychee-action from 2.5.0 to 2.6.1 ([#3137](https://github.com/timber/timber/issues/3137)) ([fbafff9](https://github.com/timber/timber/commit/fbafff9263fc33b35ce77130dc60e9119c34ff2d))
* **deps:** bump tj-actions/changed-files from 46 to 47 ([#3147](https://github.com/timber/timber/issues/3147)) ([cee39ed](https://github.com/timber/timber/commit/cee39edf85d37d3790eca371549f7dad1b566cf3))
* **deps:** update .lock file and update ci steps ([af8c48f](https://github.com/timber/timber/commit/af8c48f1dc480c8c730f91d51bfb2c49d097e592))
* Update Composer dependencies ([#3130](https://github.com/timber/timber/issues/3130)) ([46942a3](https://github.com/timber/timber/commit/46942a34833c44fcd2ec5f747d9e82d8e4a7f48d))
* Update composer.lock file with PHP 8.1 ([#3132](https://github.com/timber/timber/issues/3132)) ([184d99a](https://github.com/timber/timber/commit/184d99a6767992c40467d0a625564cfe06dd611f))
* Upgrade dev dependencies ([#3118](https://github.com/timber/timber/issues/3118)) ([8293d1a](https://github.com/timber/timber/commit/8293d1aae15a1907543fe28f2db9419e73c6acee))

## [2.3.2](https://github.com/timber/timber/compare/v2.3.1...v2.3.2) (2025-05-13)


### Bug Fixes

* Fix MenuItem::is_external() returning false positives for relative URLs ([#3089](https://github.com/timber/timber/issues/3089)) ([2a14525](https://github.com/timber/timber/commit/2a145250d3ad2ea88f7fdabc20a649720e5e3cec))
* Fix typos in source code([#3077](https://github.com/timber/timber/issues/3077)) ([d7b3b80](https://github.com/timber/timber/commit/d7b3b804c3244083f6ae60e9f760f86aa512b054))
* **security:** Bump minimum required Twig version to fix security issue in Twig ([#3104](https://github.com/timber/timber/issues/3104)) ([9766a9c](https://github.com/timber/timber/commit/9766a9c1ac58b82dc2433536ab2a1a8442bc3ffa))


### Miscellaneous Chores

* **deps:** bump lycheeverse/lychee-action from 2.0.2 to 2.2.0 ([#3078](https://github.com/timber/timber/issues/3078)) ([11a74ba](https://github.com/timber/timber/commit/11a74ba68cd05a109eff14d6fcf19119743626d9))
* **deps:** bump tj-actions/changed-files from 45 to 46 ([#3105](https://github.com/timber/timber/issues/3105)) ([d8535cf](https://github.com/timber/timber/commit/d8535cf693a5bbdae55b1396b2fa24471dad22d9))

## [2.3.1](https://github.com/timber/timber/compare/v2.3.0...v2.3.1) (2024-12-18)


### Bug Fixes

* fix avatar test ([#3071](https://github.com/timber/timber/issues/3071)) ([0e65e54](https://github.com/timber/timber/commit/0e65e54897fead31d3ba5eb3065242e294dcf51b))
* Fix bug with Attachment::path() method ([#3073](https://github.com/timber/timber/issues/3073)) ([5434dde](https://github.com/timber/timber/commit/5434dde5889f174bf1d36c0686b94b180d93fa5d))
* fix get location by id in Timber::get_menu_location() ([#3066](https://github.com/timber/timber/issues/3066)) ([5b33ba8](https://github.com/timber/timber/commit/5b33ba8475361e1e31974ee42a7e9a27e34e8b65))
* timber::get_menu(0) returns alphabetically first menu instead of nothing ([#3070](https://github.com/timber/timber/issues/3070)) ([d278f95](https://github.com/timber/timber/commit/d278f954f672c0f3bb56e0a40e5d0acf40fc0608))
* update twig & twig/cache-extra dependency to version 3.17 to fix unit tests ([cbac2e0](https://github.com/timber/timber/commit/cbac2e0fcf0b01c3bc3eaaf7de01bc721003b926))
* Use correct deprecation_info for Twig callables ([#3064](https://github.com/timber/timber/issues/3064)) ([72a013e](https://github.com/timber/timber/commit/72a013e604ea098cb2819906a7be3454f4a3802d))

## [2.3.0](https://github.com/timber/timber/compare/v2.2.0...v2.3.0) (2024-11-08)


### Features

* Add support for avif image format [#3015](https://github.com/timber/timber/issues/3015) ([#3019](https://github.com/timber/timber/issues/3019)) ([92716c1](https://github.com/timber/timber/commit/92716c1b2a9ecee090df9bebfcfcf5acf3192fc5))


### Bug Fixes

* add more default arguments to PagesMenu::build method ([#3050](https://github.com/timber/timber/issues/3050)) ([c7aea5d](https://github.com/timber/timber/commit/c7aea5d9b800836bfa51ef11f2b7493d5a8ce91b))
* Apply Rector code standard on MenuItem.php ([5d64d9a](https://github.com/timber/timber/commit/5d64d9a390664de0e32aa51a7c69c5c4964f9559))
* Fix menu location compatibility with WPML ([#2733](https://github.com/timber/timber/issues/2733)) ([8603855](https://github.com/timber/timber/commit/86038557c683fa65e0564e078c600ea2fc3ea446))
* Fix URI to FS parsing in ImageHelper ([#3027](https://github.com/timber/timber/issues/3027)) ([87d3ef4](https://github.com/timber/timber/commit/87d3ef4e81f55ddb783ad6eb7da4c96ca9c643aa)), closes [#3024](https://github.com/timber/timber/issues/3024)
* fixes an issue where in some cases images would not be rouned properly by image operations. This could lead to artifacts in the generated images. ([#3046](https://github.com/timber/timber/issues/3046)) ([10ab23d](https://github.com/timber/timber/commit/10ab23d5cfcd1b1e777a5f4a65f8e983e272b73d))
* Run CS fixes on codebase ([#3047](https://github.com/timber/timber/issues/3047)) ([48dc3fc](https://github.com/timber/timber/commit/48dc3fc5a9104251f440af6b65f6a622660a91dc))


### Miscellaneous Chores

* add several files to export-ignore ([0cd0cdf](https://github.com/timber/timber/commit/0cd0cdf3e09438f54b8e65bc408b08a98e42cdd7))
* **deps:** bump lycheeverse/lychee-action from 1.10.0 to 2.0.2 ([#3053](https://github.com/timber/timber/issues/3053)) ([480534f](https://github.com/timber/timber/commit/480534fc95cf7d0b92af0ffc1f64805a352406ea))
* **deps:** bump tj-actions/changed-files from 44 to 45 ([#3031](https://github.com/timber/timber/issues/3031)) ([880c0ff](https://github.com/timber/timber/commit/880c0ff23df5e7952cc6499d0043996a4d2c89bf))
* inherit Funding from .github repo ([5623a79](https://github.com/timber/timber/commit/5623a797483542f496df0c3002cc211d9838960e))

## [2.2.0](https://github.com/timber/timber/compare/v2.1.0...v2.2.0) (2024-05-15)


### Features

* Introduce Rector to upgrade code for PHP 8.1 ([#2977](https://github.com/timber/timber/issues/2977)) ([9edf999](https://github.com/timber/timber/commit/9edf999a6d4a12f6a0e96ffaaa38b3e48dc3ea2f))
* Upgrade Timber requirements and testing (PHP 8.1/WP 6.2/Twig 3.5) ([#2970](https://github.com/timber/timber/issues/2970)) ([a2f0f07](https://github.com/timber/timber/commit/a2f0f07e9423f66c1998b3aabccfc2d803512c33))


### Bug Fixes

* allow Timber\PostExcerpt::read_more to accept bool value ([#2937](https://github.com/timber/timber/issues/2937)) ([85e2a32](https://github.com/timber/timber/commit/85e2a32e79616f937a19f1521c1378755c0e5014))
* Fix a bug with URL check for avatars ([#3002](https://github.com/timber/timber/issues/3002)) ([456c24e](https://github.com/timber/timber/commit/456c24e7a438569d9e7fefd351f4f68cd3f7394d))
* Fix deprecation notice since twig 3.10 to now use EscaperRuntime instead of EscaperExtension ([#2997](https://github.com/timber/timber/issues/2997)) ([295349b](https://github.com/timber/timber/commit/295349b0316640014a0841acef0f185bbdb8bd2e))
* Fix problem when an empty ACF taxonomy relationship field transform loads all terms instead of none. ([#2960](https://github.com/timber/timber/issues/2960)) ([f95b82a](https://github.com/timber/timber/commit/f95b82af7cc8fa79ef8e10a75dbf62477b073ada))
* fix regression where crops with the default crop setting would s… ([#2998](https://github.com/timber/timber/issues/2998)) ([8090247](https://github.com/timber/timber/commit/809024798d720fc743fac807431144605bb1cea3))
* Fix typos in codebase ([#2968](https://github.com/timber/timber/issues/2968)) ([e40ceb3](https://github.com/timber/timber/commit/e40ceb3a72c7decaa597f6e2cdb27b4d1f3f5420))
* Improve doing_it_wrong messages for using deprecated parameters in Timber::get_attachment() and Timber::get_image() ([#2999](https://github.com/timber/timber/issues/2999)) ([e6cdf7e](https://github.com/timber/timber/commit/e6cdf7ef584f43de585d0b437cb250179d1a0045))
* Remove security patch not needed in PHP 8 ([#2983](https://github.com/timber/timber/issues/2983)) ([8a30865](https://github.com/timber/timber/commit/8a30865b753b51771b524cf8745f5ee362a7de85))
* Update admin notice for minimum required WordPress version ([#3001](https://github.com/timber/timber/issues/3001)) ([66e92a5](https://github.com/timber/timber/commit/66e92a526622afeb3eba3da52f47db2b8ae6735e))


### Miscellaneous Chores

* **deps:** bump lycheeverse/lychee-action from 1.9.3 to 1.10.0 ([#2980](https://github.com/timber/timber/issues/2980)) ([dd34720](https://github.com/timber/timber/commit/dd3472030a25ee59f760abe95c48c5fabcf54abb))
* **deps:** bump tj-actions/changed-files from 42 to 44 ([#2959](https://github.com/timber/timber/issues/2959)) ([66eabe2](https://github.com/timber/timber/commit/66eabe28a32b40d9eadaae6864c6bf7c3f8144c4))
* set proper return types on build methods ([#2976](https://github.com/timber/timber/issues/2976)) ([6b72908](https://github.com/timber/timber/commit/6b72908d473188aa756d0b8ebb6641fae747e0b4))
* Update all links in the codebase and documentation to https ([#2947](https://github.com/timber/timber/issues/2947)) ([05af54f](https://github.com/timber/timber/commit/05af54f7f5463c737299fb9b0512f79b334d2e94))

## [2.1.0](https://github.com/timber/timber/compare/2.0.0...v2.1.0) (2024-04-10)


### Features

* add  filter to cache methods ([#2878](https://github.com/timber/timber/issues/2878)) ([b347677](https://github.com/timber/timber/commit/b34767750ba5e1e3dc67942d4f42bf0def3e28aa))
* add filter for sideloaded images basename ([e4ff72f](https://github.com/timber/timber/commit/e4ff72f451e11b05887179086e4bb5a82d799184))
* add filter to $output before it is cached ([#2910](https://github.com/timber/timber/issues/2910)) ([d1356fd](https://github.com/timber/timber/commit/d1356fd550ccb9b2f9679789e345e22283f8c33c))
* add is_current and profile_link methods ([#2924](https://github.com/timber/timber/issues/2924)) ([b048da8](https://github.com/timber/timber/commit/b048da899df98ecdcfc8a04c25819fec489251a2))
* Add WP escapers via Twig filters ([#2933](https://github.com/timber/timber/issues/2933)) ([a88aa00](https://github.com/timber/timber/commit/a88aa006fe18cc329170859707462c6a1927b500))
* Allow pagination object to be generated using `$prefs` only ([99219a9](https://github.com/timber/timber/commit/99219a97f328ff5369510996c5cc0d15d551e42e))
* allow pagination object to be generated using $prefs only ([2834fd4](https://github.com/timber/timber/commit/2834fd457375f4e8467839505cdd91fe5198c39c))
* bump php-stubs/acf-pro-stubs to ^6.0 ([ac17052](https://github.com/timber/timber/commit/ac17052787d2d97eb0f37d477ea14e15b74b00f7))
* update ECS config and apply standards ([#2893](https://github.com/timber/timber/issues/2893)) ([71111e1](https://github.com/timber/timber/commit/71111e1dc0eabc78b11f45b095c638fa45374044))


### Bug Fixes

* Add patch for PHAR deserialization vulnerability for Timber 2.x (security advisory GHSA-6363-v5m4-fvq3) ([13c6b0f](https://github.com/timber/timber/commit/13c6b0f60346304f2eed4da1e0bb51566518de4a))
* adding classes in `MenuItem` ([#2905](https://github.com/timber/timber/issues/2905)) ([7e00eeb](https://github.com/timber/timber/commit/7e00eeba682e54f13a9064359306580e0e628f52))
* Allow overwrite of default avatar in comments. ([#2786](https://github.com/timber/timber/issues/2786)) ([9c6e0e3](https://github.com/timber/timber/commit/9c6e0e3035b6312de63609c65a7d38b5735d8721)), closes [#2468](https://github.com/timber/timber/issues/2468)
* **docs:** Simplify an if-check in the ACF docs ([96d2874](https://github.com/timber/timber/commit/96d287470a16cab3cc4b14aa373c88423816b3cb))
* file permissions ([#2842](https://github.com/timber/timber/issues/2842)) ([337d54d](https://github.com/timber/timber/commit/337d54d2727d3c1a511377e1b1a3c367a6ed006b))
* fix minor codestyle issue in loader.php to make easy-coding-standard happy ([#2950](https://github.com/timber/timber/issues/2950)) ([6e8b6ab](https://github.com/timber/timber/commit/6e8b6ab375df317207ea658cccb12cfb4710e64b))
* ignore acf_get_field_type void errors ([441ef9e](https://github.com/timber/timber/commit/441ef9e82478cb250373938972bc09c0c1acf154))
* make PostIterator-&gt;last_post nullable ([#2918](https://github.com/timber/timber/issues/2918)) ([064dde7](https://github.com/timber/timber/commit/064dde77998288c10cd39c26914a7e5ea934e04b))
* Prevent unneeded blog switching in multisite env. ([#2781](https://github.com/timber/timber/issues/2781)) ([d81f995](https://github.com/timber/timber/commit/d81f9951ae41b27e1134b8bf6ae7354a9bae0546))
* split test running for integrations (plugins) ([#2904](https://github.com/timber/timber/issues/2904)) ([8d03809](https://github.com/timber/timber/commit/8d03809fe2ded38f497dab7c2347fa48a8de10b9))
* tests failing since Twig 3.8.0 ([#2895](https://github.com/timber/timber/issues/2895)) ([f4a233e](https://github.com/timber/timber/commit/f4a233ec6b3afacee5db592725090d775d654de1))
* **tests:** fix missing constants in static analysis test ([ae50ccd](https://github.com/timber/timber/commit/ae50ccd25db099d18a93c96b20ecfc82e86a5c58))
* **test:** use new filter in tests ([c12e9af](https://github.com/timber/timber/commit/c12e9af6027f5bed6c418c2c933c3492e7d68d3e))
* undefined property ([9e8409e](https://github.com/timber/timber/commit/9e8409e69985925e256d7d48bb855dd95708f84f))
* unnecessary lowercasing parameters ([#2877](https://github.com/timber/timber/issues/2877)) ([664ea62](https://github.com/timber/timber/commit/664ea625504a0d781ac2efeb5e2b8a39c5ac3e70))


### Reverts

* revert changing property name ([a7b019b](https://github.com/timber/timber/commit/a7b019b75d5358c35b4237c39817d5a830e8dce2))


### Miscellaneous Chores

* Add script descriptions in composer file ([#2951](https://github.com/timber/timber/issues/2951)) ([5785128](https://github.com/timber/timber/commit/5785128c1fbb817e146bbf5fdecc270c1856bae8))
* add Timber authors ([567475e](https://github.com/timber/timber/commit/567475eb396eec7d3c80715e7db7880d2875f338))
* Create SECURITY.md ([#2939](https://github.com/timber/timber/issues/2939)) ([be36065](https://github.com/timber/timber/commit/be360651eedad4e99a59d185ecaf04d7ab6a3b11))
* **deps:** bump lycheeverse/lychee-action from 1.8.0 to 1.9.1 ([1ca79af](https://github.com/timber/timber/commit/1ca79aff20b5ac821cded348a2e4ed151bb58777))
* **deps:** bump lycheeverse/lychee-action from 1.9.1 to 1.9.3 ([#2907](https://github.com/timber/timber/issues/2907)) ([eecfb03](https://github.com/timber/timber/commit/eecfb039dd7fbf3020cdf0310f6f96b6306616b0))
* **deps:** bump peter-evans/create-issue-from-file from 4 to 5 ([#2906](https://github.com/timber/timber/issues/2906)) ([64703f8](https://github.com/timber/timber/commit/64703f86ae16d68b5706cd3bfd001a34ec821153))
* **deps:** bump ramsey/composer-install from 2 to 3 ([#2941](https://github.com/timber/timber/issues/2941)) ([97010c4](https://github.com/timber/timber/commit/97010c47a27788c262b214a62d69a530a802b6c0))
* **deps:** bump tj-actions/changed-files from 39 to 42 ([964f11a](https://github.com/timber/timber/commit/964f11aa496f577179e03f1afadbd1da1e7a5d1b))
* remove Lando config ([#2899](https://github.com/timber/timber/issues/2899)) ([6fa8ffc](https://github.com/timber/timber/commit/6fa8ffcdb51d286169b47e29ddf54f26568da95a))
* update links in contributing.md ([3b2c855](https://github.com/timber/timber/commit/3b2c855495b7877a6967537c68054aaebf972eea))
