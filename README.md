<div style="text-align: center">
<a href="https://upstatement.com/timber/"><img src="https://i.imgur.com/PbEwvZ9.png" style="display:block; margin:auto; width:100%; max-width:100%"/></a>
</div>

## Timber 2.0

Originally created by
[Jared Novack](https://github.com/jarednova), now maintained by
[Lukas Gächter](https://github.com/gchtr),
[Erik van der Bas](https://github.com/Levdbas) ([website](https://studiolemon.nl/)) and
[Nicolas Lemoine](https://github.com/nlemoine) ([website](https://n5s.dev/)), with the help of
[Upstatement](https://upstatement.com/) and [hundreds of other GitHub contributors](https://github.com/timber/timber/graphs/contributors):

[![PHP unit tests](https://github.com/timber/timber/actions/workflows/php-unit-tests.yml/badge.svg?branch=2.x)](https://github.com//timber/timber/actions/workflows/php-unit-tests.yml?query=branch:2.x)
[![Codecov](https://img.shields.io/codecov/c/github/timber/timber?style=flat)](https://app.codecov.io/gh/timber/timber)
[![Latest Stable Version](https://img.shields.io/packagist/v/timber/timber.svg?style=flat-square)](https://packagist.org/packages/timber/timber)
[![!Financial Contributors](https://opencollective.com/timber/tiers/badge.svg)](https://opencollective.com/timber/)

> [!NOTE]
> **Important information about the Timber WordPress plugin**
>
> As of Timber version 2.0, Composer is the only supported install method. The Timber plugin on WordPress.org is closed. We advise everyone to **[switch to the Composer based install of Timber 1 as a first step](https://timber.github.io/docs/v1/getting-started/switch-to-composer/)**.
>
> For more information and a list of additional resources, please visit this [discussion](https://github.com/timber/timber/discussions/2804).

## What is Timber?

> Because WordPress is awesome, but [The Loop](https://developer.wordpress.org/themes/basics/the-loop/) isn’t.

Timber helps you create fully-customized WordPress themes faster with more sustainable code. With Timber, you write your HTML using the [Twig Template Engine](https://twig.symfony.com/) separate from your PHP files.

This cleans up your theme code so, for example, your PHP file can focus on being the data/logic, while your Twig file can focus 100% on the HTML and display.

This is what Timber's `.twig` files look like (from this [Hello World example](https://gist.github.com/jarednova/dc75030fd2c7dd6fe52a6fef459c450e))

```twig
{% extends "base.twig" %}

{% block content %}
  <h1 class="big-title">{{ foo }}</h1>
  <h2 class="post-title">{{ post.title }}</h2>

  <img src="{{ post.thumbnail.src }}" />

  <div class="body">
	{{ post.content }}
  </div>
{% endblock %}
```

Once Timber is installed, it gives any WordPress theme the ability to take advantage of the power of Twig and other Timber features.

### More than a templating layer

Timber is more than a drop-in Twig renderer. It gives WordPress themes an object-oriented model for posts, terms, users, menus, images and sites, so theme code can separate data and business logic from presentation in a way that is closer to MVC. That separation makes themes easier to reason about, reuse and test: Twig handles the markup while Timber's PHP APIs provide a consistent, documented interface to WordPress data. Developers have used this structure to build maintainable custom themes and to cover rendered pages with automated browser tests. We won't claim Timber makes WordPress perfectly MVC, but it gives theme developers a much cleaner foundation than the traditional loop-and-template-functions approach.

## Documentation

* [Timber Documentation](https://timber.github.io/docs/)
* [Timber 2.0 Upgrade Guide](https://timber.github.io/docs/v2/upgrade-guides/2.0/)
* [Twig Reference](https://twig.symfony.com/doc/3.x/)
* [Overview / Getting Started Guide](https://timber.github.io/docs/v2/getting-started/introduction/)

* * *

### Installation

Follow the [Installation Guide](https://timber.github.io/docs/v2/installation/installation/) for how to install Timber using Composer.

### What Now?

Setup the [Timber Starter Theme](https://timber.github.io/docs/v2/installation/installation/#use-the-starter-theme). Once you have that installed in your WordPress setup, continue reading the [Getting Started guide to Theming](https://timber.github.io/docs/v2/getting-started/introduction/).

## Supported versions

Timber 2.x follows a fixed support policy for PHP and WordPress:

- **PHP**: the 4 most recent minor versions, currently 8.3, 8.4, 8.5 and 8.6.
- **WordPress**: the 3 most recent major releases, currently 7.0, 7.1 and 7.2.

We review this every December, after the new PHP version (late November) and the last WordPress major release of the year have shipped. When a version drops out of the window, we raise the minimum in `composer.json` and `Timber::MINIMUM_WP_VERSION` and remove it from our test matrix. Maintainers can find the checklist for this in [CONTRIBUTING.md](CONTRIBUTING.md#supported-php-and-wordpress-versions).

## Timber’s mission

Timber is a tool for developers who want to translate their HTML into high-quality WordPress themes through an intuitive, consistent and fully-accessible interface.
* **Intuitive**: The API is written to be user-centric around a programmer's expectations.
* **Consistent**: WordPress objects can be accessed through common polymorphic properties like slug, ID and name.
* **Accessible**: No black boxes. Every effort is made so the developer has access to 100% of their HTML.

### What does it look like?
Nothing. Timber is meant for you to build a theme on. Like [underscores](https://github.com/Automattic/_s) it comes style-free, because you're the style expert. Instead, Timber handles the logic you need to make a kick-ass looking site.

### Who is it good for?
Timber is great for any WordPress developer who cares about writing good, maintainable code. It helps teams of designers and developers working together. At [Upstatement](https://upstatement.com) we made Timber because while our entire team needs to participate in building WordPress sites, not everyone knows the ins-and-outs of the_loop(),  codex and PHP (nor should they). With Timber your best WordPress engineer can focus on building the `.php` files with requests from WordPress and pass the data into `.twig` files. Once there, designers can easily mark-up data and build out a site's look-and-feel.

### Should I use it?

Timber is MIT-licensed, so please use in personal or commercial work. Just don't re-sell it. Timber is used on [tens of thousands of sites](https://www.upstatement.com/timber/#showcase) (and tons more we don't know about)

## Timber 1

> [!WARNING]
> Timber 1 has reached its end of life. It no longer receives updates of any kind, including security fixes. Only the 2.x release line is supported. Please follow the [Timber 2.0 Upgrade Guide](https://timber.github.io/docs/v2/upgrade-guides/2.0/) to migrate.

You can find the code for Timber 1 on the [1.x branch](https://github.com/timber/timber/tree/1.x) and read the Timber 1 documentation [over here](https://timber.github.io/docs/v1/).

## Links

### Related & Official Projects

* [**Twig**](https://github.com/twigphp/Twig) The template language used by Timber.
* [**Timber Starter Theme**](https://github.com/timber/starter-theme) The "_s" of Timber to give you an easy start to the most basic theme you can build upon and customize.
* [**wp-i18n-twig**](https://github.com/timber/wp-i18n-twig) WP CLI Command to grab translatable strings from Twig files.
* [**Timber Debug Bar**](https://github.com/timber/debug-bar-timber) Adds a debug bar panel that will show you which template is in-use and the data sent to your twig file.
* [**Timber Rings**](https://github.com/timber/rings) A [Query Monitor](https://wordpress.org/plugins/query-monitor/) panel that profiles your Twig templates and shows which template line rendered any element of the page.

### Related Timber Projects

See [**Awesome Timber**](https://github.com/timber/awesome-timber) for a curated list of starter themes, frameworks, extensions and tools built on Timber.

## Reporting Security Issues
To disclose a security issue to our team, please submit a report via [GitHub](https://github.com/timber/timber/security).

## Support
Please post on [StackOverflow under the "Timber" tag](https://stackoverflow.com/questions/tagged/timber). Please use GitHub issues _only_ for specific bugs, feature requests and other types of issues.

## Contributing & Community
We love PRs! Read the [Contributor Guidelines](https://github.com/timber/timber/blob/master/CONTRIBUTING.md) for more info. Say hello, share your tips/work, and spread the love on Twitter at [@TimberWP](https://twitter.com/TimberWP).

## Sponsor us

Since 2013 our goal at Timber is to create a library to that helps you create fully-customized WordPress themes _faster_ with more _sustainable code_.

Through the collaborative efforts of both our dedicated team and countless contributors, we have invested numerous hours in maintaining and enhancing Timber. To keep doing that, we rely on the invaluable support of our sponsors.

Are you a WordPress pro or part of an agency who relies on Timber? Keep the magic alive by [becoming a sponsor](https://opencollective.com/timber)! By becoming a sponsor, you contribute to the continuous maintenance and enhancement of Timber, ultimately benefiting developers worldwide.

## Documentation

The Official [Documentation for Timber](https://timber.github.io/docs/) is generated from the contents of this repository:

* Documentation for classes and functions is [auto generated](https://github.com/timber/docs). Any changes to the [Reference section](https://timber.github.io/docs/v2/reference/) of the docs should be made by editing the function’s DocBlock. For inline documentation, we follow the [WordPress PHP Documentation Standards](https://make.wordpress.org/core/handbook/best-practices/inline-documentation-standards/php/).
* To make a change to one of the guides, edit the relevant file in the [`docs` directory](https://github.com/timber/timber/tree/2.x/docs).
