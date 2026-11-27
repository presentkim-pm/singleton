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
 * @name        HandSoundproof
 * @main        kim\present\singleton\HandSoundproof
 * @version     2.0.0
 * @api         5.51.0
 * @description Mute the hand sounds
 *
 *   (\ /)
 *  ( . .) ♥
 *  c(")(")
 */

declare(strict_types=1);

namespace kim\present\singleton;

use pocketmine\event\Listener;
use pocketmine\event\server\DataPacketSendEvent;
use pocketmine\network\mcpe\protocol\LevelSoundEventPacket;
use pocketmine\network\mcpe\protocol\types\LevelSoundEvent;
use pocketmine\plugin\PluginBase;
use function array_filter;
use function array_values;
use function count;
use function in_array;

class HandSoundproof extends PluginBase implements Listener{

	/** Sound ids the server plays when a player swings at / hits something */
	public const HAND_SOUNDS = [
		LevelSoundEvent::ATTACK_NODAMAGE,
		LevelSoundEvent::ATTACK_STRONG,
	];

	public static function isHandSound(string $sound) : bool{
		return in_array($sound, self::HAND_SOUNDS, true);
	}

	public function onEnable() : void{
		$this->getServer()->getPluginManager()->registerEvents($this, $this);
	}

	/**
	 * The client never sends these sounds anymore (the server plays them), so they are removed from outgoing packets.
	 *
	 * @priority HIGHEST
	 */
	public function onDataPacketSend(DataPacketSendEvent $event) : void{
		$packets = $event->getPackets();
		$filtered = array_filter(
			$packets,
			static fn($packet) => !($packet instanceof LevelSoundEventPacket && self::isHandSound($packet->sound))
		);
		if(count($filtered) === count($packets)){
			return;
		}
		if(count($filtered) === 0){
			$event->cancel();
		}else{
			$event->setPackets(array_values($filtered));
		}
	}
}
