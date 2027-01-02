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

namespace pocketmine\network\mcpe\protocol;

use pocketmine\network\mcpe\protocol\serializer\PacketSerializer;
use pocketmine\network\mcpe\protocol\types\PlayerListEntry;
use pocketmine\network\mcpe\protocol\types\skin\SkinData;
use function count;

class PlayerListPacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::PLAYER_LIST_PACKET;

	public const TYPE_ADD = 0;
	public const TYPE_REMOVE = 1;

	public int $type;
	/** @var PlayerListEntry[] */
	public array $entries = [];

	/**
	 * @generate-create-func
	 * @param PlayerListEntry[] $entries
	 */
	private static function create(int $type, array $entries) : self{
		$result = new self;
		$result->type = $type;
		$result->entries = $entries;
		return $result;
	}

	/**
	 * @param PlayerListEntry[] $entries
	 */
	public static function add(array $entries) : self{
		return self::create(self::TYPE_ADD, $entries);
	}

	/**
	 * @param PlayerListEntry[] $entries
	 */
	public static function remove(array $entries) : self{
		return self::create(self::TYPE_REMOVE, $entries);
	}

	protected function decodePayload(PacketSerializer $in) : void{
		$this->type = $in->getByte();
		$count = $in->getUnsignedVarInt();
		for($i = 0; $i < $count; ++$i){
			$entry = new PlayerListEntry();

			if($this->type === self::TYPE_ADD){
				$entry->uuid = $in->getUUID();
				$entry->actorUniqueId = $in->getActorUniqueId();
				$entry->username = $in->getString();

				if($in->getProtocol() < ProtocolInfo::PROTOCOL_V1_13_0_1){
					if($in->getProtocol() < ProtocolInfo::PROTOCOL_V1_7_0_2){
						$entry->thirdPartyName = $in->getString();
						$entry->platform = $in->getVarInt();
					}
					$skinId = $in->getString();
					$skinData = $in->getString();
					$capeData = $in->getString();
					$skinGeometryName = $in->getString();
					$skinGeometryData = $in->getString();

					$entry->skinData = SkinData::fromLegacy(
						$skinId,
						$skinData,
						$capeData,
						$skinGeometryName,
						$skinGeometryData
					);
				}

				$entry->xboxUserId = $in->getString();
				$entry->platformChatId = $in->getString();

				if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_13_0_1){
					if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_13_0_7){
						$entry->buildPlatform = $in->getLInt();
					}

					$entry->skinData = $in->getSkin();
					if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_13_0_7){
						$entry->isTeacher = $in->getBool();
						$entry->isHost = $in->getBool();
					}
				}
			}else{
				$entry->uuid = $in->getUUID();
			}

			$this->entries[$i] = $entry;
		}

		if($in->getProtocol() === ProtocolInfo::PROTOCOL_V1_14_0_1 || ($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_16_0_53 && $in->getProtocol() !== ProtocolInfo::PROTOCOL_V1_16_0_55)){
			if($this->type === self::TYPE_ADD){
				for($i = 0; $i < $count; ++$i){
					$this->entries[$i]->skinData->setVerified($in->getBool());
				}
			}
		}
	}

	protected function encodePayload(PacketSerializer $out) : void{
		$out->putByte($this->type);
		$out->putUnsignedVarInt(count($this->entries));
		foreach($this->entries as $entry){
			if($this->type === self::TYPE_ADD){
				$out->putUUID($entry->uuid);
				$out->putActorUniqueId($entry->actorUniqueId);
				$out->putString($entry->username);

				if($out->getProtocol() < ProtocolInfo::PROTOCOL_V1_13_0_1){
					if($out->getProtocol() < ProtocolInfo::PROTOCOL_V1_7_0_2){
						$out->putString($entry->thirdPartyName);
						$out->putVarInt($entry->platform);
					}
					$out->putString($entry->skinData->getSkinId());
					$out->putString($entry->skinData->getSkinImage()->getData());
					$out->putString($entry->skinData->getCapeImage()->getData());
					$out->putString($entry->skinData->getGeometryName());
					$out->putString($entry->skinData->getGeometryData());
				}

				$out->putString($entry->xboxUserId);
				$out->putString($entry->platformChatId);

				if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_13_0_1){
					if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_13_0_7){
						$out->putLInt($entry->buildPlatform);
					}

					$out->putSkin($entry->skinData);

					if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_13_0_7){
						$out->putBool($entry->isTeacher);
						$out->putBool($entry->isHost);
					}
				}
			}else{
				$out->putUUID($entry->uuid);
			}
		}

		if($out->getProtocol() === ProtocolInfo::PROTOCOL_V1_14_0_1 || ($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_16_0_53 && $out->getProtocol() !== ProtocolInfo::PROTOCOL_V1_16_0_55)){
			if($this->type === self::TYPE_ADD){
				foreach($this->entries as $entry){
					$out->putBool($entry->skinData->isVerified());
				}
			}
		}
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handlePlayerList($this);
	}

	public function translate(PacketTranslatorInterface $translator) : ?self{
		return $translator->translatePlayerList($this);
	}
}
