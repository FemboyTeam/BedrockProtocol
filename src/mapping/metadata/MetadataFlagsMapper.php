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

namespace pocketmine\network\mcpe\protocol\mapping\metadata;

use pocketmine\network\mcpe\protocol\mapping\metadata\constants\flags\EntityMetadataFlags261;
use pocketmine\network\mcpe\protocol\mapping\metadata\constants\flags\EntityMetadataFlags270;
use pocketmine\network\mcpe\protocol\mapping\metadata\constants\flags\EntityMetadataFlags290;
use pocketmine\network\mcpe\protocol\mapping\metadata\constants\flags\EntityMetadataFlags310;
use pocketmine\network\mcpe\protocol\mapping\metadata\constants\flags\EntityMetadataFlags340;
use pocketmine\network\mcpe\protocol\mapping\metadata\constants\flags\EntityMetadataFlags354;
use pocketmine\network\mcpe\protocol\mapping\metadata\constants\flags\EntityMetadataFlags390;
use pocketmine\network\mcpe\protocol\mapping\metadata\constants\flags\EntityMetadataFlags407;
use pocketmine\network\mcpe\protocol\mapping\metadata\constants\flags\EntityMetadataFlags475;
use pocketmine\network\mcpe\protocol\mapping\metadata\constants\flags\EntityMetadataFlags560;
use pocketmine\network\mcpe\protocol\mapping\metadata\constants\flags\EntityMetadataFlags575;
use pocketmine\network\mcpe\protocol\mapping\metadata\constants\flags\EntityMetadataFlags594;
use pocketmine\network\mcpe\protocol\mapping\metadata\constants\flags\EntityMetadataFlags622;
use pocketmine\network\mcpe\protocol\mapping\ProtocolMappingTable;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\protocol\types\entity\EntityMetadataFlags;
use pocketmine\network\mcpe\protocol\utils\FallbackProtocolSingletonTrait;

class MetadataFlagsMapper extends ProtocolMappingTable{
	use FallbackProtocolSingletonTrait {
		FallbackProtocolSingletonTrait::__construct as private __protocolConstruct;
	}

	public const FALLBACK_PROTOCOLS = [
		ProtocolInfo::PROTOCOL_V1_20_40 => EntityMetadataFlags622::class,
		ProtocolInfo::PROTOCOL_V1_20_10 => EntityMetadataFlags594::class,
		ProtocolInfo::PROTOCOL_V1_19_70 => EntityMetadataFlags575::class,
		ProtocolInfo::PROTOCOL_V1_19_50 => EntityMetadataFlags560::class,
		ProtocolInfo::PROTOCOL_V1_18_0 => EntityMetadataFlags475::class,
		ProtocolInfo::PROTOCOL_V1_16_0_64 => EntityMetadataFlags407::class,
		ProtocolInfo::PROTOCOL_V1_14_0_1 => EntityMetadataFlags390::class,
		ProtocolInfo::PROTOCOL_V1_11_0_7 => EntityMetadataFlags354::class,
		ProtocolInfo::PROTOCOL_V1_10_0_3 => EntityMetadataFlags340::class,
		ProtocolInfo::PROTOCOL_V1_8_0_4 => EntityMetadataFlags310::class,
		ProtocolInfo::PROTOCOL_V1_7_0_2 => EntityMetadataFlags290::class,
		ProtocolInfo::PROTOCOL_V1_5_0_0 => EntityMetadataFlags270::class,
		ProtocolInfo::PROTOCOL_V1_4_0 => EntityMetadataFlags261::class
	];

	public const CORE_CONSTANTS = EntityMetadataFlags::class;

	public function __construct(int $protocol){
		$this->__protocolConstruct($protocol);

		parent::__construct($protocol);
	}
}
