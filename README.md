# My Training Progress Block

## Summary

This free learner companion block connects the Moodle dashboard to AI Training
Matrix's personal My Training view, helping learners find their training and
review course and credential status.

## Description

The block sits on a learner's Moodle dashboard and shows their own training
progress from AI Training Matrix, with a link to the full My Training view.
It stores no data of its own and relies on the parent plugin's access and
evidence checks.

## Features

- Display the current learner's training information.
- Link to the full personal training view.
- Reuse the parent plugin's access and evidence checks.

## Requirements

- A compatible AI Training Matrix release, as declared in version.php.
- Moodle 4.4 or later within the declared supported range.
- Training requirements configured in the parent plugin.

## Installation

1. Install or update AI Training Matrix first.
2. Install block_trainingmatrix in blocks/trainingmatrix.
3. Complete Moodle's administrator upgrade screen.
4. Add My Training Progress to the learner dashboard.

## Usage

Learners review their own training and follow authorised links to the full
view or courses. The block does not generate certificates or change completion
records. Optional pathway and certificate information depends on the relevant
parent integrations being installed and configured.

## Pricing

This companion block is free. The parent plugin has its own acquisition price.

## Licence

GNU GPL v3 or later.
