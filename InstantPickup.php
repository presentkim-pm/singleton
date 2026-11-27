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
 * @name        InstantPickup
 * @main        kim\present\singleton\InstantPickup
 * @version     2.0.0
 * @api         5.51.0
 * @description Instant pickup
 *
 *   (\ /)
 *  ( . .) ♥
 *  c(")(")
 */

declare(strict_types=1);

namespace kim\present\singleton;

use pocketmine\block\tile\Container;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\Listener;
use pocketmine\plugin\PluginBase;

class InstantPickup extends PluginBase implements Listener{

	public function onEnable() : void{
		$this->getServer()->getPluginManager()->registerEvents($this, $this);
	}

	/**
	 * @priority HIGHEST
	 */
	public function onBlockBreak(BlockBreakEvent $event) : void{
		$player = $event->getPlayer();
		if(!$player->isSurvival()){
			return;
		}

		$inventory = $player->getInventory();
		$event->setDrops($inventory->addItem(...$event->getDrops()));

		$tile = $player->getWorld()->getTile($event->getBlock()->getPosition());
		if($tile instanceof Container){
			//the real inventory, so that a double chest only gives up the broken half
			$tileInventory = $tile->getRealInventory();
			$tileInventory->setContents($inventory->addItem(...$tileInventory->getContents()));
		}
	}
}
