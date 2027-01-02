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

namespace pocketmine\network\mcpe\protocol\mapping\sound;

use pocketmine\network\mcpe\protocol\mapping\ProtocolMappingTable;
use pocketmine\network\mcpe\protocol\mapping\sound\constants\LevelSoundEvent261;
use pocketmine\network\mcpe\protocol\mapping\sound\constants\LevelSoundEvent310;
use pocketmine\network\mcpe\protocol\mapping\sound\constants\LevelSoundEvent350;
use pocketmine\network\mcpe\protocol\mapping\sound\constants\LevelSoundEvent360;
use pocketmine\network\mcpe\protocol\mapping\sound\constants\LevelSoundEvent428;
use pocketmine\network\mcpe\protocol\mapping\sound\constants\LevelSoundEvent475;
use pocketmine\network\mcpe\protocol\mapping\sound\constants\LevelSoundEvent486;
use pocketmine\network\mcpe\protocol\mapping\sound\constants\LevelSoundEvent560;
use pocketmine\network\mcpe\protocol\mapping\sound\constants\LevelSoundEvent567;
use pocketmine\network\mcpe\protocol\mapping\sound\constants\LevelSoundEvent575;
use pocketmine\network\mcpe\protocol\mapping\sound\constants\LevelSoundEvent594;
use pocketmine\network\mcpe\protocol\mapping\sound\constants\LevelSoundEvent622;
use pocketmine\network\mcpe\protocol\mapping\sound\constants\LevelSoundEvent630;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\protocol\types\LevelSoundEvent;
use pocketmine\network\mcpe\protocol\utils\FallbackProtocolSingletonTrait;

class SoundIdMapper extends ProtocolMappingTable{
	use FallbackProtocolSingletonTrait {
		FallbackProtocolSingletonTrait::__construct as private __protocolConstruct;
	}

	public const FALLBACK_PROTOCOLS = [
		ProtocolInfo::CURRENT_PROTOCOL => LevelSoundEvent630::class,
		ProtocolInfo::PROTOCOL_V1_20_40 => LevelSoundEvent622::class,
		ProtocolInfo::PROTOCOL_V1_20_10 => LevelSoundEvent594::class,
		ProtocolInfo::PROTOCOL_V1_19_70 => LevelSoundEvent575::class,
		ProtocolInfo::PROTOCOL_V1_19_60 => LevelSoundEvent567::class,
		ProtocolInfo::PROTOCOL_V1_19_50 => LevelSoundEvent560::class,
		ProtocolInfo::PROTOCOL_V1_18_10 => LevelSoundEvent486::class,
		ProtocolInfo::PROTOCOL_V1_18_0 => LevelSoundEvent475::class,
		ProtocolInfo::PROTOCOL_V1_16_210_58 => LevelSoundEvent428::class,
		ProtocolInfo::PROTOCOL_V1_12_0_2 => LevelSoundEvent360::class,
		ProtocolInfo::PROTOCOL_V1_11_0_1 => LevelSoundEvent350::class,
		ProtocolInfo::PROTOCOL_V1_8_0_4 => LevelSoundEvent310::class,
		ProtocolInfo::PROTOCOL_V1_4_0 => LevelSoundEvent261::class
	];

	public const CORE_CONSTANTS = LevelSoundEvent::class;

	public function __construct(int $protocol){
		$this->__protocolConstruct($protocol);

		parent::__construct($protocol);
	}
}
