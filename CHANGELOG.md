# Changelog

## 2.0.0 (2026-11-27)

The scripts for the original [pmmp/PocketMine-MP](https://github.com/pmmp/PocketMine-MP) are kept on the
[`legacy/pmmp-5.44`](https://github.com/presentkim-pm/singleton/tree/legacy/pmmp-5.44) branch.

### Breaking changes
- Every script targets [axolotl-pm/PocketMine-MP](https://github.com/axolotl-pm/PocketMine-MP) `5.51` (`@api 5.51.0`)
  and **PHP 8.4+**, and is now version `2.0.0`.
- Scripts use a plain `namespace kim\present\singleton;`. `StealHumanoidSkin` moved from
  `kim\present\singleton\humanoid` to `kim\present\singleton`.

### Fixes and changes per script
- **HandSoundproof**: the server ignores sound packets sent by clients, so cancelling `DataPacketReceiveEvent` no longer
  did anything. It now removes the `attack.nodamage` / `attack.strong` sounds from outgoing packets.
- **InstantFurnace**: reflects the current `Furnace` fields (`remainingFuelTime`, `cookTime`) and uses the cook duration
  of the furnace type, so blast furnaces and smokers work too.
- **InstantPickup**: uses the 5.x world and tile API; takes items from the real inventory of a container, so breaking
  one half of a double chest no longer empties both halves.
- **ProtectItemFrame**: `Tile->namedtag` no longer exists, so the protection modes are kept in
  `plugin_data/ProtectItemFrame/protected.json`. Uses the `ItemFrame` block, registers the `itemframe.protect.*`
  permissions through `DefaultPermissions` (op by default) and forgets a frame's protection when it is broken.
- **RubberBand**: restores the original max player count when disabled.
- **StealHumanoidSkin**: no longer needs the removed Humanoid plugin; it works with any vanilla `Human` entity
  (left click is an attack, which is cancelled, right click is an entity interaction) and gives the new skin a fresh id.

### Other
- PHPUnit tests check every script's header, main class and event handlers, the reflected server fields, and the pure
  logic; GitHub Actions CI runs them.
