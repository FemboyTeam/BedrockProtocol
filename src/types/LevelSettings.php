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

namespace pocketmine\network\mcpe\protocol\types;

use pocketmine\network\mcpe\protocol\PacketDecodeException;
use pocketmine\network\mcpe\protocol\ProtocolInfo;
use pocketmine\network\mcpe\protocol\serializer\PacketSerializer;
use pocketmine\utils\BinaryDataException;

final class LevelSettings{

	public int $seed;
	public SpawnSettings $spawnSettings;
	public int $generator = GeneratorType::OVERWORLD;
	public int $worldGamemode;
	public int $difficulty;
	public BlockPosition $spawnPosition;
	public bool $hasAchievementsDisabled = true;
	public bool $isEditorMode = false;
	public int $editorWorldType = EditorWorldType::NON_EDITOR;
	public bool $createdInEditorMode = false;
	public bool $exportedFromEditorMode = false;
	public int $time = -1;
	public int $eduEditionOffer = EducationEditionOffer::NONE;
	public bool $eduMode = false;
	public bool $hasEduFeaturesEnabled = false;
	public string $eduProductUUID = "";
	public float $rainLevel;
	public float $lightningLevel;
	public bool $hasConfirmedPlatformLockedContent = false;
	public bool $isMultiplayerGame = true;
	public bool $hasLANBroadcast = true;
	public bool $hasXboxLiveBroadcast = false;
	public int $xboxLiveBroadcastMode = MultiplayerGameVisibility::PUBLIC;
	public int $platformBroadcastMode = MultiplayerGameVisibility::PUBLIC;
	public bool $commandsEnabled;
	public bool $isTexturePacksRequired = true;
	/**
	 * @var GameRule[]
	 * @phpstan-var array<string, GameRule>
	 */
	public array $gameRules = [];
	public Experiments $experiments;
	public bool $hasBonusChestEnabled = false;
	public bool $hasStartWithMapEnabled = false;
	public bool $hasTrustPlayersEnabled = false;
	public int $defaultPlayerPermission = PlayerPermissions::MEMBER; //TODO

	public int $serverChunkTickRadius = 4; //TODO (leave as default for now)

	public bool $hasPlatformBroadcast = false;
	public bool $xboxLiveBroadcastIntent = false;
	public bool $hasLockedBehaviorPack = false;
	public bool $hasLockedResourcePack = false;
	public bool $isFromLockedWorldTemplate = false;
	public bool $useMsaGamertagsOnly = false;
	public bool $isFromWorldTemplate = false;
	public bool $isWorldTemplateOptionLocked = false;
	public bool $onlySpawnV1Villagers = false;
	public bool $disablePersona = false;
	public bool $disableCustomSkins = false;
	public bool $muteEmoteAnnouncements = false;
	public string $vanillaVersion = ProtocolInfo::MINECRAFT_VERSION_NETWORK;
	public int $limitedWorldWidth = 0;
	public int $limitedWorldLength = 0;
	public bool $isNewNether = true;
	public ?EducationUriResource $eduSharedUriResource = null;
	public ?bool $experimentalGameplayOverride = null;
	public int $chatRestrictionLevel = ChatRestrictionLevel::NONE;
	public bool $disablePlayerInteractions = false;

	/**
	 * @throws BinaryDataException
	 * @throws PacketDecodeException
	 */
	public static function read(PacketSerializer $in) : self{
		//TODO: in the future we'll use promoted properties + named arguments for decoding, but for now we stick with
		//this shitty way to limit BC breaks (needs more R&D)
		$result = new self;
		$result->internalRead($in);
		return $result;
	}

	/**
	 * @throws BinaryDataException
	 * @throws PacketDecodeException
	 */
	private function internalRead(PacketSerializer $in) : void{
		if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_18_30){
			$this->seed = $in->getLLong();
		}else{
			$this->seed = $in->getVarInt();
		}
		$this->spawnSettings = SpawnSettings::read($in);
		$this->generator = $in->getVarInt();
		$this->worldGamemode = $in->getVarInt();
		$this->difficulty = $in->getVarInt();
		$this->spawnPosition = $in->getBlockPosition();
		$this->hasAchievementsDisabled = $in->getBool();
		if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_20_30){
			$this->editorWorldType = $in->getVarInt();
		}elseif($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_10){
			$this->isEditorMode = $in->getBool();
		}
		if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_80){
			$this->createdInEditorMode = $in->getBool();
			$this->exportedFromEditorMode = $in->getBool();
		}
		$this->time = $in->getVarInt();
		if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_13_0_1){
			$this->eduEditionOffer = $in->getVarInt();
		}else{
			$this->eduMode = $in->getBool();
		}
		$this->hasEduFeaturesEnabled = $in->getBool();
		if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_15_0_51){
			$this->eduProductUUID = $in->getString();
		}
		$this->rainLevel = $in->getLFloat();
		$this->lightningLevel = $in->getLFloat();
		if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_9_0_3){
			$this->hasConfirmedPlatformLockedContent = $in->getBool();
		}
		$this->isMultiplayerGame = $in->getBool();
		$this->hasLANBroadcast = $in->getBool();
		if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_9_0_0){
			$this->xboxLiveBroadcastMode = $in->getVarInt();
			$this->platformBroadcastMode = $in->getVarInt();
		}else{
			$this->hasXboxLiveBroadcast = $in->getBool();
		}
		$this->commandsEnabled = $in->getBool();
		$this->isTexturePacksRequired = $in->getBool();
		$this->gameRules = $in->getGameRules();
		if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_16_100_60){
			$this->experiments = Experiments::read($in);
		}
		$this->hasBonusChestEnabled = $in->getBool();
		$this->hasStartWithMapEnabled = $in->getBool();
		if($in->getProtocol() < ProtocolInfo::PROTOCOL_V1_9_0_0){
			$this->hasTrustPlayersEnabled = $in->getBool();
		}
		$this->defaultPlayerPermission = $in->getVarInt();
		if($in->getProtocol() < ProtocolInfo::PROTOCOL_V1_9_0_0){
			$this->xboxLiveBroadcastMode = $in->getVarInt();
		}
		$this->serverChunkTickRadius = $in->getLInt();
		if($in->getProtocol() < ProtocolInfo::PROTOCOL_V1_9_0_0){
			$this->hasPlatformBroadcast = $in->getBool();
			$this->platformBroadcastMode = $in->getVarInt();
			$this->xboxLiveBroadcastIntent = $in->getBool();
		}
		$this->hasLockedBehaviorPack = $in->getBool();
		$this->hasLockedResourcePack = $in->getBool();
		$this->isFromLockedWorldTemplate = $in->getBool();
		if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_7_0_2){
			$this->useMsaGamertagsOnly = $in->getBool();
			if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_8_0_9){
				$this->isFromWorldTemplate = $in->getBool();
				$this->isWorldTemplateOptionLocked = $in->getBool();
				if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_12_0_3){
					$this->onlySpawnV1Villagers = $in->getBool();
					if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_13_0_1){
						if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_20){
							$this->disablePersona = $in->getBool();
							$this->disableCustomSkins = $in->getBool();
							if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_60){
								$this->muteEmoteAnnouncements = $in->getBool();
							}
						}
						$this->vanillaVersion = $in->getString();
						if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_15_0_51){
							$this->limitedWorldWidth = $in->getLInt();
							$this->limitedWorldLength = $in->getLInt();
							if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_16_0_51){
								$this->isNewNether = $in->getBool();
								if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_16_0_64){
									if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_17_30){
										$this->eduSharedUriResource = EducationUriResource::read($in);
									}
									$this->experimentalGameplayOverride = $in->readOptional(\Closure::fromCallable([$in, 'getBool']));
									if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_20){
										$this->chatRestrictionLevel = $in->getByte();
										$this->disablePlayerInteractions = $in->getBool();
									}
								}
							}
						}
					}
				}
			}
		}
	}

	public function write(PacketSerializer $out) : void{
		if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_18_30){
			$out->putLLong($this->seed);
		}else{
			$out->putVarInt($this->seed);
		}
		$this->spawnSettings->write($out);
		$out->putVarInt($this->generator);
		$out->putVarInt($this->worldGamemode);
		$out->putVarInt($this->difficulty);
		$out->putBlockPosition($this->spawnPosition);
		$out->putBool($this->hasAchievementsDisabled);
		if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_20_30){
			$out->putVarInt($this->editorWorldType);
		}elseif($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_10){
			$out->putBool($this->isEditorMode);
		}
		if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_80){
			$out->putBool($this->createdInEditorMode);
			$out->putBool($this->exportedFromEditorMode);
		}
		$out->putVarInt($this->time);
		if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_13_0_1){
			$out->putVarInt($this->eduEditionOffer);
		}else{
			$out->putBool($this->eduMode);
		}
		$out->putBool($this->hasEduFeaturesEnabled);
		if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_15_0_51){
			$out->putString($this->eduProductUUID);
		}
		$out->putLFloat($this->rainLevel);
		$out->putLFloat($this->lightningLevel);
		if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_9_0_3){
			$out->putBool($this->hasConfirmedPlatformLockedContent);
		}
		$out->putBool($this->isMultiplayerGame);
		$out->putBool($this->hasLANBroadcast);
		if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_9_0_0){
			$out->putVarInt($this->xboxLiveBroadcastMode);
			$out->putVarInt($this->platformBroadcastMode);
		}else{
			$out->putBool($this->hasXboxLiveBroadcast);
		}
		$out->putBool($this->commandsEnabled);
		$out->putBool($this->isTexturePacksRequired);
		$out->putGameRules($this->gameRules);
		if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_16_100_60){
			$this->experiments->write($out);
		}
		$out->putBool($this->hasBonusChestEnabled);
		$out->putBool($this->hasStartWithMapEnabled);
		if($out->getProtocol() < ProtocolInfo::PROTOCOL_V1_9_0_0){
			$out->putBool($this->hasTrustPlayersEnabled);
		}
		$out->putVarInt($this->defaultPlayerPermission);
		if($out->getProtocol() < ProtocolInfo::PROTOCOL_V1_9_0_0){
			$out->putVarInt($this->xboxLiveBroadcastMode);
		}
		$out->putLInt($this->serverChunkTickRadius);
		if($out->getProtocol() < ProtocolInfo::PROTOCOL_V1_9_0_0){
			$out->putBool($this->hasPlatformBroadcast);
			$out->putVarInt($this->platformBroadcastMode);
			$out->putBool($this->xboxLiveBroadcastIntent);
		}
		$out->putBool($this->hasLockedBehaviorPack);
		$out->putBool($this->hasLockedResourcePack);
		$out->putBool($this->isFromLockedWorldTemplate);
		if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_7_0_2){
			$out->putBool($this->useMsaGamertagsOnly);
			if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_8_0_9){
				$out->putBool($this->isFromWorldTemplate);
				$out->putBool($this->isWorldTemplateOptionLocked);
				if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_12_0_3){
					$out->putBool($this->onlySpawnV1Villagers);
					if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_13_0_1){
						if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_20){
							$out->putBool($this->disablePersona);
							$out->putBool($this->disableCustomSkins);
							if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_60){
								$out->putBool($this->muteEmoteAnnouncements);
							}
						}
						$out->putString($this->vanillaVersion);
						if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_15_0_51){
							$out->putLInt($this->limitedWorldWidth);
							$out->putLInt($this->limitedWorldLength);
							if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_16_0_51){
								$out->putBool($this->isNewNether);
								if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_16_0_64){
									if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_17_30){
										($this->eduSharedUriResource ?? new EducationUriResource("", ""))->write($out);
									}
									$out->writeOptional($this->experimentalGameplayOverride, \Closure::fromCallable([$out, 'putBool']));
									if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_20){
										$out->putByte($this->chatRestrictionLevel);
										$out->putBool($this->disablePlayerInteractions);
									}
								}
							}
						}
					}
				}
			}
		}
	}
}
