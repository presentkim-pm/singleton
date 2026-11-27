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
 * @name        RubberBand
 * @main        kim\present\singleton\RubberBand
 * @version     2.0.0
 * @api         5.51.0
 * @description Set max players to player count + 1
 *
 *   (\ /)
 *  ( . .) ♥
 *  c(")(")
 */

declare(strict_types=1);

namespace kim\present\singleton;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;
use pocketmine\plugin\PluginBase;
use pocketmine\Server;
use function count;

class RubberBand extends PluginBase implements Listener{

	/** Name of the private Server field this plugin drives */
	public const FIELD_MAX_PLAYERS = "maxPlayers";

	private \ReflectionProperty $maxPlayersProperty;

	private int $originalMaxPlayers;

	/**
	 * @throws \ReflectionException
	 */
	public function onLoad() : void{
		$this->maxPlayersProperty = new \ReflectionProperty(Server::class, self::FIELD_MAX_PLAYERS);
	}

	public function onEnable() : void{
		$this->originalMaxPlayers = $this->getServer()->getMaxPlayers();
		$this->recalculateMaxPlayers(1);

		$this->getServer()->getPluginManager()->registerEvents($this, $this);
	}

	public function onDisable() : void{
		if(isset($this->originalMaxPlayers)){
			$this->maxPlayersProperty->setValue($this->getServer(), $this->originalMaxPlayers);
		}
	}

	/**
	 * @priority HIGHEST
	 */
	public function onPlayerJoin(PlayerJoinEvent $event) : void{
		$this->recalculateMaxPlayers(1);
	}

	/**
	 * The quitting player is still counted while this event is called.
	 *
	 * @priority HIGHEST
	 */
	public function onPlayerQuit(PlayerQuitEvent $event) : void{
		$this->recalculateMaxPlayers(0);
	}

	/**
	 * Set the server's max players to `{PLAYER_COUNT} + $addition`
	 */
	public function recalculateMaxPlayers(int $addition) : void{
		$server = $this->getServer();
		$this->maxPlayersProperty->setValue($server, count($server->getOnlinePlayers()) + $addition);
	}
}
