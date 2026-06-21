# Veterinary Pet Diet & Nutrition Calculator for Laravel

[![Latest Stable Version](https://img.shields.io/github/v/release/kheredia04/pet-diet-calculator?style=flat-square)](https://github.com/kheredia04/pet-diet-calculator)
[![License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE.md)

A native Laravel package to calculate Resting Energy Requirements (RER), Maintenance Energy Requirements (MER), and daily recommended water intake for dogs and cats based on the official **WSAVA** (World Small Animal Veterinary Association) guidelines.

---

## Features

- **RER Calculation:** Computes basal caloric needs using standard metabolic formulas ($70 \times \text{weight}^{0.75}$).
- **MER Calculation:** Adjusts caloric needs dynamically using custom multiplier factors based on life stages and conditions.
- **Water Intake Recommendation:** Computes baseline daily fluid volume requirements.
- **Extensible Configuration:** Publish and alter multiplier parameters anytime.
- **Strictly Typed:** Leverages PHP 8.2+ Enums and modern architectural principles.

---

## Installation

You can install the package via composer (once published):

```bash
composer require kheredia04/pet-diet-calculator