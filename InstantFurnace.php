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
 * @name        InstantFurnace
 * @main        kim\present\singleton\InstantFurnace
 * @version     2.0.0
 * @api         5.51.0
 * @description Instant furnace
 *
 *   (\ /)
 *  ( . .) ♥
 *  c(")(")
 */

declare(strict_types=1);

namespace kim\present\singleton;

use pocketmine\block\tile\Furnace;
use pocketmine\event\inventory\FurnaceBurnEvent;
use pocketmine\event\inventory\FurnaceSmeltEvent;
use pocketmine\event\Listener;
use pocketmine\plugin\PluginBase;

class InstantFurnace extends PluginBase implements Listener{

	/** Names of the private Furnace fields this plugin drives */
	public const FIELD_COOK_TIME = "cookTime";
	public const FIELD_FUEL_TIME = "remainingFuelTime";

	private \ReflectionProperty $cookTimeProperty;
	private \ReflectionProperty $fuelTimeProperty;

	/**
	 * @throws \ReflectionException
	 */
	public function onLoad() : void{
		$class = new \ReflectionClass(Furnace::class);
		$this->cookTimeProperty = $class->getProperty(self::FIELD_COOK_TIME);
		$this->fuelTimeProperty = $class->getProperty(self::FIELD_FUEL_TIME);
	}

	public function onEnable() : void{
		$this->getServer()->getPluginManager()->registerEvents($this, $this);
	}

	/**
	 * Fuel is being consumed: skip the cooking time but charge the fuel for it.
	 *
	 * @priority HIGHEST
	 */
	public function onFurnaceBurn(FurnaceBurnEvent $event) : void{
		$furnace = $event->getFurnace();
		$duration = $furnace->getFurnaceType()->getCookDurationTicks();
		$burnTime = $event->getBurnTime();
		if($burnTime > $duration){
			$event->setBurnTime($burnTime - ($duration - 1));
			//the furnace adds one tick right after this event, which completes the cook
			$this->cookTimeProperty->setValue($furnace, $duration - 1);
		}
	}

	/**
	 * An item was smelted: queue the next one for the following tick while the fuel lasts.
	 *
	 * @priority HIGHEST
	 */
	public function onFurnaceSmelt(FurnaceSmeltEvent $event) : void{
		$furnace = $event->getFurnace();
		$duration = $furnace->getFurnaceType()->getCookDurationTicks();
		$fuelTime = $this->fuelTimeProperty->getValue($furnace);
		if($fuelTime > $duration - 1){
			$this->fuelTimeProperty->setValue($furnace, $fuelTime - ($duration - 1));
			//the furnace subtracts the duration right after this event
			$this->cookTimeProperty->setValue($furnace, 2 * $duration - 1);
		}elseif($furnace->getInventory()->getFuel()->getFuelTime() > $duration){
			//out of burning fuel, but the next fuel item is enough: carry the leftover over to the next cook
			$this->fuelTimeProperty->setValue($furnace, 1);
			$this->cookTimeProperty->setValue($furnace, $this->cookTimeProperty->getValue($furnace) + $fuelTime);
		}
	}
}
