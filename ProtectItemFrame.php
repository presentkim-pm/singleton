<?php

/**
 *  ____                           _   _  ___
 * |  _ \ _ __ ___  ___  ___ _ __ | |_| |/ (_)_ __ ___
 * | |_) | '__/ _ \/ __|/ _ \ '_ \| __| ' /| | '_ ` _ \
 * |  __/| | |  __/\__ \  __/ | | | |_| . \| | | | | | |
 * |_|   |_|  \___||___/\___|_| |_|\__|_|\_\_|_| |_| |_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the MIT License. see <https://opensource.org/licenses/MIT>.
 *
 *
 * @author      PresentKim (debe3721@gmail.com)
 * @link        https://github.com/PresentKim
 * @license     https://opensource.org/licenses/MIT MIT License
 *
 * @name        ProtectItemFrame
 * @main        kim\present\singleton\ProtectItemFrame
 * @version     2.0.0
 * @api         5.51.0
 * @description Protect item frame by stick
 *
 *   (\ /)
 *  ( . .) ♥
 *  c(")(")
 */

declare(strict_types=1);

namespace kim\present\singleton;

use pocketmine\block\ItemFrame;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\item\Stick;
use pocketmine\permission\DefaultPermissions;
use pocketmine\permission\Permission;
use pocketmine\permission\PermissionManager;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\TextFormat;
use pocketmine\world\Position;
use function file_get_contents;
use function file_put_contents;
use function is_array;
use function is_dir;
use function is_int;
use function is_file;
use function json_decode;
use function json_encode;
use function mkdir;
use const JSON_PRETTY_PRINT;
use const JSON_THROW_ON_ERROR;

class ProtectItemFrame extends PluginBase implements Listener{

	public const PROTECTED_NONE = 0;

	public const PROTECTED_DROP = 1;

	public const PROTECTED_ROTATE = 2;

	public const PERMISSION_MAKE = "itemframe.protect.make";
	public const PERMISSION_DROP = "itemframe.protect.drop";
	public const PERMISSION_ROTATE = "itemframe.protect.rotate";

	private const DATA_FILE = "protected.json";

	/**
	 * Protection mode of the item frames, by {@see positionKey()}
	 *
	 * @var int[]
	 * @phpstan-var array<string, int>
	 */
	private array $modes = [];

	/** Next mode in the stick cycle: none -> drop -> drop & rotate -> none */
	public static function nextMode(int $mode) : int{
		return ($mode + 1) % 3;
	}

	public static function positionKey(string $worldFolder, int $x, int $y, int $z) : string{
		return "$worldFolder:$x:$y:$z";
	}

	private static function keyOf(Position $position) : string{
		return self::positionKey($position->getWorld()->getFolderName(), $position->getFloorX(), $position->getFloorY(), $position->getFloorZ());
	}

	public function onEnable() : void{
		$this->loadModes();
		$this->registerPermissions();
		$this->getServer()->getPluginManager()->registerEvents($this, $this);
	}

	public function onDisable() : void{
		$this->saveModes();
	}

	private function registerPermissions() : void{
		$manager = PermissionManager::getInstance();
		if($manager->getPermission(self::PERMISSION_MAKE) !== null){
			return;
		}
		$operator = $manager->getPermission(DefaultPermissions::ROOT_OPERATOR);
		$grantedBy = $operator !== null ? [$operator] : [];
		DefaultPermissions::registerPermission(new Permission(self::PERMISSION_MAKE, "Make itemframe protect"), $grantedBy);
		DefaultPermissions::registerPermission(new Permission(self::PERMISSION_DROP, "Drop itemframe item"), $grantedBy);
		DefaultPermissions::registerPermission(new Permission(self::PERMISSION_ROTATE, "Rotate itemframe item"), $grantedBy);
	}

	private function loadModes() : void{
		$file = $this->getDataFolder() . self::DATA_FILE;
		if(!is_file($file)){
			return;
		}
		try{
			$data = json_decode((string) file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
		}catch(\JsonException $e){
			$this->getLogger()->warning("Could not read " . self::DATA_FILE . ": " . $e->getMessage());
			return;
		}
		if(is_array($data)){
			foreach($data as $key => $mode){
				if(is_int($mode) && $mode > self::PROTECTED_NONE){
					$this->modes[(string) $key] = $mode;
				}
			}
		}
	}

	private function saveModes() : void{
		if(!is_dir($this->getDataFolder())){
			mkdir($this->getDataFolder(), 0777, true);
		}
		file_put_contents($this->getDataFolder() . self::DATA_FILE, json_encode($this->modes, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
	}

	/**
	 * @priority HIGHEST
	 */
	public function onPlayerInteract(PlayerInteractEvent $event) : void{
		$block = $event->getBlock();
		if(!$block instanceof ItemFrame || $block->getFramedItem() === null){
			return;
		}

		$key = self::keyOf($block->getPosition());
		$mode = $this->modes[$key] ?? self::PROTECTED_NONE;
		$player = $event->getPlayer();

		if($event->getAction() === PlayerInteractEvent::LEFT_CLICK_BLOCK){
			if($event->getItem() instanceof Stick){
				if($player->hasPermission(self::PERMISSION_MAKE)){
					$mode = self::nextMode($mode);
					if($mode === self::PROTECTED_NONE){
						unset($this->modes[$key]);
						$player->sendMessage(TextFormat::DARK_GREEN . "[Protect] unprotected");
					}else{
						$this->modes[$key] = $mode;
						$player->sendMessage(TextFormat::GREEN . ($mode === self::PROTECTED_DROP ? "[Protect] protected drop" : "[Protect] protected drop & rotate"));
					}
					$this->saveModes();
				}else{
					$player->sendMessage(TextFormat::RED . "[Protect] You don't have permission");
				}
				$event->cancel();
			}elseif($mode !== self::PROTECTED_NONE && !$player->hasPermission(self::PERMISSION_DROP)){
				$event->cancel();
			}
		}elseif($mode === self::PROTECTED_ROTATE && !$player->hasPermission(self::PERMISSION_ROTATE)){
			$event->cancel();
		}
	}

	/**
	 * Forget the protection when the frame is broken.
	 *
	 * @priority MONITOR
	 */
	public function onBlockBreak(BlockBreakEvent $event) : void{
		$block = $event->getBlock();
		if($block instanceof ItemFrame && isset($this->modes[$key = self::keyOf($block->getPosition())])){
			unset($this->modes[$key]);
			$this->saveModes();
		}
	}
}
