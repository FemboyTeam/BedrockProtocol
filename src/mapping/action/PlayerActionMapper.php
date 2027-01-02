<?php

/*
 * This file is part of forked BedrockProtocol by FemboyTeam.
 * Link: https://github.com/FemboyTeam/BedrockProtocol/
 * Copyright (C) 2014-2022 PocketMine Team <https://github.com/pmmp/BedrockProtocol>
 *
 *  ⠀⠀⣽⣿⣿⣿⣧⠀⠀⠀⠠⣤⣄⡀⠀⠀⠀⠀⣰⣿⣿⣿⣿⣿⡆⠀
 *  ⠀⢀⣿⣿⣿⣿⣿⣷⡀⠀⠀⢿⣿⣿⣦⡀⠀⣰⣿⣿⣿⣿⣿⣿⡇⠀
 *  ⠀⢸⣿⣿⣿⣿⣿⣿⡿⠄⣠⣤⣿⣿⣿⣿⣄⣿⣿⣿⣿⣿⣿⣿⡇⠀
 *  ⠀⢸⣿⣿⣿⣿⣿⣿⣤⣬⣭⣬⣬⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⡇⠀
 *  ⠀⢸⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⠇⠀
 *  ⠀⠀⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⡿⠿⠿⠿⠿⣿⣿⡿⠀⠀
 *  ⠀⠀⠸⣿⣧⠀⣴⡆⠀⠀⢸⣿⣿⣿⣿⠀⠀⢸⣿⡌⣶⣿⠟⠁⠀⠀
 *  ⠀⠀⠀⠹⡿⢸⣿⡇⠀⠀⢸⣿⣿⣿⣿⠀⠀⢈⣿⡇⢸⣯⣤⣤⠀⠀
 *  ⠀⠙⣿⣿⣇⢸⣿⣇⠀⢀⣾⡿⢿⣿⣿⣀⣀⣼⣿⡇⣸⣿⡿⠁⠀⠀
 *  ⠀⠀⢀⡟⡉⠞⢻⣿⣿⣿⣿⣶⣾⣿⣿⣿⣿⣿⠋⠘⣹⣿⡄⠀⠀⠀
 *  ⠀⠀⣼⣿⣧⣶⣿⣿⣿⣟⠻⢋⣍⣉⣋⣼⣿⣿⣿⣶⢿⣿⣿⡄⠀⠀
 *  ⠀⠀⠉⠉⠀⠙⠻⢿⣿⣿⣿⣿⣿⣿⣿⣿⡿⠿⠛⠁⠀⠉⠀⠀⠀⠀
 *  ⠀⠀⠀⠀⠀⠀⠀⠠⣬⣭⣽⣿⣿⣿⣿⣿⣷⡀⠀⠀⠀⠀⠀⠀⠀⠀
 *  ⠀⠀⠀⠀⠀⠀⠀⠀⠙⣿⣿⣿⣿⣿⣿⣿⣿⣷⡀⠀⠀⠀⠀⠀⠀⠀
 *  ⠀⠀⠀⠀⠀⠀⠀⠀⠼⢿⣿⣿⣿⣿⣿⣿⣿⣿⣧⠀⠀⠀⠀⠀⠀⠀
 *  ⠀⠀⠀⠀⠀⠀⠀⠀⠀⣼⣿⣿⣿⣿⣿⣿⣿⣿⣿⡄⠀⠀⠀⠀⠀⠀
 *  ⠀⠀⠀⠀⠀⠀⠀⠀⢀⣿⣿⣿⣿⣿⣿⣿⣿⣿⣿⡇⠀⠀⠀⠀⠀⠀
 *
 * BedrockProtocol is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol\mapping\action;

use pocketmine\network\mcpe\protocol\mapping\action\constants\PlayerAction261;
use pocketmine\network\mcpe\protocol\mapping\action\constants\PlayerAction270;
use pocketmine\network\mcpe\protocol\mapping\action\constants\PlayerAction360;
use pocketmine\network\mcpe\protocol\mapping\action\constants\PlayerAction419;
use pocketmine\network\mcpe\protocol\mapping\action\constants\PlayerAction428;
use pocketmine\network\mcpe\protocol\mapping\action\constants\PlayerAction527;
use pocketmine\network\mcpe\protocol\mapping\action\constants\PlayerAction567;
use pocketmine\network\mcpe\protocol\mapping\action\constants\PlayerAction594;
use pocketmine\network\mcpe\protocol\mapping\action\constants\PlayerAction618;
use pocketmine\network\mcpe\protocol\mapping\action\constants\PlayerAction622;
use pocketmine\network\mcpe\protocol\mapping\ProtocolMappingTable;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\protocol\types\PlayerAction;
use pocketmine\network\mcpe\protocol\utils\FallbackProtocolSingletonTrait;

class PlayerActionMapper extends ProtocolMappingTable{
	use FallbackProtocolSingletonTrait {
		FallbackProtocolSingletonTrait::__construct as private __protocolConstruct;
	}

	public const FALLBACK_PROTOCOLS = [
		ProtocolInfo::PROTOCOL_V1_20_40 => PlayerAction622::class,
		ProtocolInfo::PROTOCOL_V1_20_30 => PlayerAction618::class,
		ProtocolInfo::PROTOCOL_V1_20_10 => PlayerAction594::class,
		ProtocolInfo::PROTOCOL_V1_19_60 => PlayerAction567::class,
		ProtocolInfo::PROTOCOL_V1_19_0 => PlayerAction527::class,
		ProtocolInfo::PROTOCOL_V1_16_210_58 => PlayerAction428::class,
		ProtocolInfo::PROTOCOL_V1_16_100_60 => PlayerAction419::class,
		ProtocolInfo::PROTOCOL_V1_12_0_2 => PlayerAction360::class,
		ProtocolInfo::PROTOCOL_V1_5_0_0 => PlayerAction270::class,
		ProtocolInfo::PROTOCOL_V1_4_0 => PlayerAction261::class
	];

	public const CORE_CONSTANTS = PlayerAction::class;

	public function __construct(int $protocol){
		$this->__protocolConstruct($protocol);

		parent::__construct($protocol);
	}
}
