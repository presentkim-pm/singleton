<!-- PROJECT BADGES -->
<div align="center">

![Version][version-badge]
[![Stars][stars-badge]][stars-url]
[![License][license-badge]][license-url]

</div>


<!-- PROJECT LOGO -->
<br />
<div align="center">
  <h3>singleton</h3>
  <p align="center">
    A collection of single-file script plugins for axolotl-pm/PocketMine-MP.

[Report a bug][issues-url] · [Request a feature][issues-url]

  </p>
</div>


<!-- ABOUT THE PROJECT -->

### Overview

- **What it is**
  - Every plugin in this repository is **one `.php` file** with a `@name` / `@main` / `@api` header, loaded directly by
    the server's script plugin loader. No `plugin.yml`, no phar, no build step.
  - The scripts are small, independent of each other and meant to be dropped in or deleted one by one.

### Scripts

| Script                                      | Description                                                                                  |
|---------------------------------------------|----------------------------------------------------------------------------------------------|
| [HandSoundproof](HandSoundproof.php)         | Mutes the hand sounds (`attack.nodamage`, `attack.strong`) by filtering them from outgoing packets. |
| [InstantFurnace](InstantFurnace.php)         | Furnaces smelt instantly, one item per tick, using the same amount of fuel as before.        |
| [InstantPickup](InstantPickup.php)           | Survival players put block drops (and the contents of a broken container) straight into their inventory. |
| [ProtectItemFrame](ProtectItemFrame.php)     | Hit an item frame with a stick to cycle its protection: none, no drop, no drop and no rotate. Needs the `itemframe.protect.*` permissions (op by default). |
| [RubberBand](RubberBand.php)                 | Keeps the server's max player count at online players + 1, so there is always exactly one free slot. |
| [StealHumanoidSkin](StealHumanoidSkin.php)   | Left click a human (NPC) entity to wear its skin texture, right click it to wear its model. |

---

### Installation & Requirements

- **Server**
  - [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` or higher (`@api 5.51.0`).
  - PHP `8.4` or higher.
- **Installation**
  - Copy the `.php` file(s) you want into your server's `plugins` directory and restart the server.
- **Old versions**
  - The scripts for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) are kept on the
    [`legacy/pmmp-5.44`](https://github.com/presentkim-pm/singleton/tree/legacy/pmmp-5.44) branch.
- **Development**
  - `composer install` pulls the server as a dev dependency, `composer test` runs the PHPUnit tests that check every
    script's header, main class and event handlers against the server sources.

---

### License

See the [LICENSE](LICENSE) file.


<!-- MARKDOWN LINKS & IMAGES -->
[version-badge]: https://img.shields.io/badge/version-2.0.0-blue
[stars-badge]: https://img.shields.io/github/stars/presentkim-pm/singleton?style=flat
[stars-url]: https://github.com/presentkim-pm/singleton/stargazers
[license-badge]: https://img.shields.io/github/license/presentkim-pm/singleton
[license-url]: https://github.com/presentkim-pm/singleton/blob/main/LICENSE
[issues-url]: https://github.com/presentkim-pm/singleton/issues
