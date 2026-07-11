---
name: laravel-interactions
description: Integrates and uses edram/laravel-interactions in Laravel applications. Use when installing or configuring the package, adding Interacts or Interactable traits, implementing like, favorite, subscribe, follow, vote, or custom actions, querying likers/followers/voters, attaching feed interaction status, or listening for interaction events.
metadata:
  author: edram
  version: 2026.07.11
---

Consumer guidance for adding Laravel Interactions to an application through its public configuration, traits, relationships, methods, and events.

- Install and configure the package before changing application models.
- Add `Interacts` to actors and `Interactable` to targets; models that do both use both traits.
- Prefer the built-in semantic APIs for like, favorite, subscribe, follow, and vote.
- Use the generic API for application-specific actions such as bookmark or reaction.
- Modify application code only; do not patch the package under `vendor/`.
- Read only the reference needed for the current integration task.

## Core

| Topic | Description | Reference |
|-------|-------------|-----------|
| Setup | Installation, published configuration/migration, key types, and model traits | [core-setup](references/core-setup.md) |
| Built-in Interactions | Like, favorite, subscribe, follow, vote, collections, and relation queries | [core-built-in-interactions](references/core-built-in-interactions.md) |

## Features

| Topic | Description | Reference |
|-------|-------------|-----------|
| Custom Actions and Status | Generic interactions, metadata/value, feed status, events, and deletion behavior | [features-custom-actions](references/features-custom-actions.md) |
