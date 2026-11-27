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
 * @name        StealHumanoidSkin
 * @main        kim\present\singleton\StealHumanoidSkin
 * @version     2.0.0
 * @api         5.51.0
 * @description Stil humanoid's skin
 *
 *   (\ /)
 *  ( . .) ♥
 *  c(")(")
 */

declare(strict_types=1);

namespace kim\present\singleton;

use pocketmine\entity\Human;
use pocketmine\entity\Skin;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerEntityInteractEvent;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;
use function bin2hex;
use function random_bytes;

/**
 * Left click a human (NPC) entity to wear its skin, right click it to wear its model.
 */
class StealHumanoidSkin extends PluginBase implements Listener{

	public function onEnable() : void{
		$this->getServer()->getPluginManager()->registerEvents($this, $this);
	}

	/**
	 * Skin texture of $humanoid with the cape and model of $player
	 */
	public static function stealTexture(Skin $player, Skin $humanoid) : Skin{
		return new Skin(self::newSkinId(), $humanoid->getSkinData(), $player->getCapeData(), $player->getGeometryName(), $player->getGeometryData());
	}

	/**
	 * Skin texture and cape of $player with the model of $humanoid
	 */
	public static function stealModel(Skin $player, Skin $humanoid) : Skin{
		return new Skin(self::newSkinId(), $player->getSkinData(), $player->getCapeData(), $humanoid->getGeometryName(), $humanoid->getGeometryData());
	}

	private static function newSkinId() : string{
		//a fresh id, so that clients do not reuse a cached skin
		return "steal-" . bin2hex(random_bytes(4));
	}

	/**
	 * A left click is an attack: it is cancelled so that the human is not hurt.
	 *
	 * @priority HIGHEST
	 */
	public function onEntityDamageByEntity(EntityDamageByEntityEvent $event) : void{
		$player = $event->getDamager();
		$humanoid = $event->getEntity();
		if($player instanceof Player && $humanoid instanceof Human && !$humanoid instanceof Player){
			$event->cancel();
			$this->apply($player, self::stealTexture($player->getSkin(), $humanoid->getSkin()));
		}
	}

	/**
	 * @priority HIGHEST
	 */
	public function onPlayerEntityInteract(PlayerEntityInteractEvent $event) : void{
		$player = $event->getPlayer();
		$humanoid = $event->getEntity();
		if($humanoid instanceof Human && !$humanoid instanceof Player){
			$this->apply($player, self::stealModel($player->getSkin(), $humanoid->getSkin()));
		}
	}

	private function apply(Player $player, Skin $skin) : void{
		$player->setSkin($skin);
		$player->sendSkin();
	}
}
