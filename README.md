# singleton

A collection of small, single-feature PocketMine-MP plugins, one per file:

- `HandSoundproof`: mutes the hand sounds.
- `InstantFurnace`: makes furnaces smelt and burn instantly.
- `InstantPickup`: picks up dropped items instantly.
- `ProtectItemFrame`: protects item frames, using a stick.
- `RubberBand`: sets the max player count to the current player count + 1.
- `StealHumanoidSkin`: copies a humanoid entity's skin.

> [!WARNING]
> This project is archived and no longer maintained.
>
> **Reason:** PocketMine-MP itself provides `pocketmine\utils\SingletonTrait`, so this project is no longer needed.
>
> **Replacement:** `pocketmine\utils\SingletonTrait`, provided by PocketMine-MP.
>
> The files target the old PocketMine-MP APIs 3.0.0-ALPHA11 and 4.0.0 (set in the `@api` annotations; there is no `plugin.yml`) and will not work on axolotl-pm/PocketMine-MP 5.51.

## License

Licensed under the GNU Affero General Public License v3.0. See [LICENSE](LICENSE).
