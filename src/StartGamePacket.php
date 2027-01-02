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

use pocketmine\math\Vector3;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\nbt\TreeRoot;
use pocketmine\network\mcpe\protocol\serializer\NetworkNbtSerializer;
use pocketmine\network\mcpe\protocol\serializer\PacketSerializer;
use pocketmine\network\mcpe\protocol\types\BlockPaletteEntry;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\network\mcpe\protocol\types\ItemTypeEntry;
use pocketmine\network\mcpe\protocol\types\LegacyBlockPaletteEntry;
use pocketmine\network\mcpe\protocol\types\LevelSettings;
use pocketmine\network\mcpe\protocol\types\NetworkPermissions;
use pocketmine\network\mcpe\protocol\types\PlayerMovementSettings;
use Ramsey\Uuid\UuidInterface;
use function count;

class StartGamePacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::START_GAME_PACKET;

	public int $actorUniqueId;
	public int $actorRuntimeId;
	public int $playerGamemode;

	public Vector3 $playerPosition;

	public float $pitch;
	public float $yaw;

	/** @phpstan-var CacheableNbt<CompoundTag>  */
	public CacheableNbt $playerActorProperties; //same as SyncActorPropertyPacket content

	public LevelSettings $levelSettings;

	public bool $isMovementServerAuthoritative = true;
	public bool $correctClientMovement = false;
	public float $playerMovementTolerance = 0.1;

	public string $levelId = ""; //base64 string, usually the same as world folder name in vanilla
	public string $worldName;
	public string $premiumWorldTemplateId = "";
	public bool $isTrial = false;
	public PlayerMovementSettings $playerMovementSettings;
	public int $currentTick = 0; //only used if isTrial is true
	public int $enchantmentSeed = 0;
	public string $multiplayerCorrelationId = ""; //TODO: this should be filled with a UUID of some sort
	public bool $enableNewInventorySystem = false; //TODO
	public string $serverSoftwareVersion;
	public UuidInterface $worldTemplateId; //why is this here twice ??? mojang
	public bool $enableClientSideChunkGeneration;
	public bool $blockNetworkIdsAreHashes = false; //new in 1.19.80, possibly useful for multi version
	public NetworkPermissions $networkPermissions;

	/**
	 * @var BlockPaletteEntry[]
	 * @phpstan-var list<BlockPaletteEntry>
	 */
	public array $blockPalette = [];

	/**
	 * @var LegacyBlockPaletteEntry[]
	 * @phpstan-var list<LegacyBlockPaletteEntry>
	 */
	public array $legacyBlockPalette = [];

	/**
	 * Checksum of the full block palette. This is a hash of some weird stringified version of the NBT.
	 * This is used along with the baseGameVersion to check for inconsistencies in the block palette.
	 * Fill with 0 if you don't want to bother having the client verify the palette (seems pointless anyway).
	 */
	public int $blockPaletteChecksum;

	/**
	 * @var ItemTypeEntry[]
	 * @phpstan-var list<ItemTypeEntry>
	 */
	public array $itemTable;

	/**
	 * @generate-create-func
	 * @param BlockPaletteEntry[]       $blockPalette
	 * @param LegacyBlockPaletteEntry[] $legacyBlockPalette
	 * @param ItemTypeEntry[]           $itemTable
	 * @phpstan-param CacheableNbt<CompoundTag>     $playerActorProperties
	 * @phpstan-param list<BlockPaletteEntry>       $blockPalette
	 * @phpstan-param list<LegacyBlockPaletteEntry> $legacyBlockPalette
	 * @phpstan-param list<ItemTypeEntry>           $itemTable
	 */
	public static function create(
		int $actorUniqueId,
		int $actorRuntimeId,
		int $playerGamemode,
		Vector3 $playerPosition,
		float $pitch,
		float $yaw,
		CacheableNbt $playerActorProperties,
		LevelSettings $levelSettings,
		bool $isMovementServerAuthoritative,
		bool $correctClientMovement,
		float $playerMovementTolerance,
		string $levelId,
		string $worldName,
		string $premiumWorldTemplateId,
		bool $isTrial,
		PlayerMovementSettings $playerMovementSettings,
		int $currentTick,
		int $enchantmentSeed,
		string $multiplayerCorrelationId,
		bool $enableNewInventorySystem,
		string $serverSoftwareVersion,
		UuidInterface $worldTemplateId,
		bool $enableClientSideChunkGeneration,
		bool $blockNetworkIdsAreHashes,
		NetworkPermissions $networkPermissions,
		array $blockPalette,
		array $legacyBlockPalette,
		int $blockPaletteChecksum,
		array $itemTable,
	) : self{
		$result = new self;
		$result->actorUniqueId = $actorUniqueId;
		$result->actorRuntimeId = $actorRuntimeId;
		$result->playerGamemode = $playerGamemode;
		$result->playerPosition = $playerPosition;
		$result->pitch = $pitch;
		$result->yaw = $yaw;
		$result->playerActorProperties = $playerActorProperties;
		$result->levelSettings = $levelSettings;
		$result->isMovementServerAuthoritative = $isMovementServerAuthoritative;
		$result->correctClientMovement = $correctClientMovement;
		$result->playerMovementTolerance = $playerMovementTolerance;
		$result->levelId = $levelId;
		$result->worldName = $worldName;
		$result->premiumWorldTemplateId = $premiumWorldTemplateId;
		$result->isTrial = $isTrial;
		$result->playerMovementSettings = $playerMovementSettings;
		$result->currentTick = $currentTick;
		$result->enchantmentSeed = $enchantmentSeed;
		$result->multiplayerCorrelationId = $multiplayerCorrelationId;
		$result->enableNewInventorySystem = $enableNewInventorySystem;
		$result->serverSoftwareVersion = $serverSoftwareVersion;
		$result->worldTemplateId = $worldTemplateId;
		$result->enableClientSideChunkGeneration = $enableClientSideChunkGeneration;
		$result->blockNetworkIdsAreHashes = $blockNetworkIdsAreHashes;
		$result->networkPermissions = $networkPermissions;
		$result->blockPalette = $blockPalette;
		$result->legacyBlockPalette = $legacyBlockPalette;
		$result->blockPaletteChecksum = $blockPaletteChecksum;
		$result->itemTable = $itemTable;
		return $result;
	}

	protected function decodePayload(PacketSerializer $in) : void{
		$this->actorUniqueId = $in->getActorUniqueId();
		$this->actorRuntimeId = $in->getActorRuntimeId();
		$this->playerGamemode = $in->getVarInt();

		$this->playerPosition = $in->getVector3();

		$this->pitch = $in->getLFloat();
		$this->yaw = $in->getLFloat();

		$this->levelSettings = LevelSettings::read($in);

		if($in->getProtocol() === ProtocolInfo::PROTOCOL_V1_13_0_12 || $in->getProtocol() === ProtocolInfo::PROTOCOL_V1_13_0_15){
			$this->isMovementServerAuthoritative = $in->getBool();
			$this->correctClientMovement = $in->getBool();
			$this->playerMovementTolerance = $in->getLFloat();
		}

		$this->levelId = $in->getString();
		$this->worldName = $in->getString();
		$this->premiumWorldTemplateId = $in->getString();
		$this->isTrial = $in->getBool();
		if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_13_0_16){
			if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_16_100_60){
				$this->playerMovementSettings = PlayerMovementSettings::read($in);
			}else{
				$this->isMovementServerAuthoritative = $in->getBool();
			}
		}
		$this->currentTick = $in->getLLong();

		$this->enchantmentSeed = $in->getVarInt();

		if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_6_0_1){
			$this->blockPalette = [];
			$this->legacyBlockPalette = [];
			if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_13_0_1){
				if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_16_100_60){
					for($i = 0, $len = $in->getUnsignedVarInt(); $i < $len; ++$i){
						$blockName = $in->getString();
						$state = $in->getNbtCompoundRoot();
						$this->blockPalette[] = new BlockPaletteEntry($blockName, new CacheableNbt($state));
					}
				}else{
					$blockPalette = $in->getNbtRoot()->getTag();
					if(!($blockPalette instanceof ListTag)){
						throw new PacketDecodeException("Expected TAG_List NBT root");
					}

					foreach($blockPalette->getValue() as $state){
						if(!($state instanceof CompoundTag)){
							throw new PacketDecodeException("Expected TAG_Compound NBT state");
						}

						$name = $state->getCompoundTag("block");
						if($name === null) {
							throw new PacketDecodeException("Expected TAG_Compound NBT block");
						}

						$this->blockPalette[] = new BlockPaletteEntry($name->getString("name"), new CacheableNbt($state));
					}
				}
			}else{
				for($i = 0, $len = $in->getUnsignedVarInt(); $i < $len; ++$i){
					$name = $in->getString();
					$metadata = $in->getLShort();
					if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_12_0_2){
						$legacyId = $in->getLShort();
					}

					$this->legacyBlockPalette[] = new LegacyBlockPaletteEntry($name, $metadata, $legacyId ?? 0);
				}
			}

			$this->itemTable = [];
			if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_12_0_2){
				for($i = 0, $count = $in->getUnsignedVarInt(); $i < $count; ++$i){
					$stringId = $in->getString();
					$numericId = $in->getSignedLShort();
					if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_16_100_60){
						$isComponentBased = $in->getBool();
					}

					$this->itemTable[] = new ItemTypeEntry($stringId, $numericId, $isComponentBased ?? false);
				}
			}

			if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_6_0_8){
				$this->multiplayerCorrelationId = $in->getString();
				if($in->getProtocol() === ProtocolInfo::PROTOCOL_V1_11_0_7){
					$this->levelSettings->onlySpawnV1Villagers = $in->getBool();
				}elseif($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_15_0_51){
					$this->enableNewInventorySystem = $in->getBool();
					if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_17_0){
						$this->serverSoftwareVersion = $in->getString();
						if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_18_0){
							if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_0){
								$this->playerActorProperties = new CacheableNbt($in->getNbtCompoundRoot());
							}
							$this->blockPaletteChecksum = $in->getLLong();
							if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_0){
								$this->worldTemplateId = $in->getUUID();
								if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_20){
									$this->enableClientSideChunkGeneration = $in->getBool();
									if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_80){
										$this->blockNetworkIdsAreHashes = $in->getBool();
										if($in->getProtocol() >= ProtocolInfo::PROTOCOL_V1_20_0){
											$this->networkPermissions = NetworkPermissions::decode($in);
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

	protected function encodePayload(PacketSerializer $out) : void{
		$out->putActorUniqueId($this->actorUniqueId);
		$out->putActorRuntimeId($this->actorRuntimeId);
		$out->putVarInt($this->playerGamemode);

		$out->putVector3($this->playerPosition);

		$out->putLFloat($this->pitch);
		$out->putLFloat($this->yaw);

		$this->levelSettings->write($out);

		if($out->getProtocol() === ProtocolInfo::PROTOCOL_V1_13_0_12 || $out->getProtocol() === ProtocolInfo::PROTOCOL_V1_13_0_15){
			$out->putBool($this->isMovementServerAuthoritative);
			$out->putBool($this->correctClientMovement);
			$out->putLFloat($this->playerMovementTolerance);
		}

		$out->putString($this->levelId);
		$out->putString($this->worldName);
		$out->putString($this->premiumWorldTemplateId);
		$out->putBool($this->isTrial);
		if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_13_0_16){
			if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_16_100_60){
				$this->playerMovementSettings->write($out);
			}else{
				$out->putBool($this->isMovementServerAuthoritative);
			}
		}
		$out->putLLong($this->currentTick);

		$out->putVarInt($this->enchantmentSeed);

		if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_6_0_1){
			if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_13_0_1){
				if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_16_100_60){
					$out->putUnsignedVarInt(count($this->blockPalette));
					foreach($this->blockPalette as $entry){
						$out->putString($entry->getName());
						$out->put($entry->getStates()->getEncodedNbt());
					}
				}else{
					$palette = new ListTag();
					foreach($this->blockPalette as $entry){
						$palette->push($entry->getStates()->getRoot());
					}
					$out->put((new NetworkNbtSerializer())->write(new TreeRoot($palette)));
				}
			}else{
				$out->putUnsignedVarInt(count($this->legacyBlockPalette));
				foreach($this->legacyBlockPalette as $entry){
					$out->putString($entry->getName());
					$out->putLShort($entry->getMetadata());
					if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_12_0_2){
						$out->putLShort($entry->getLegacyId());
					}
				}
			}

			if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_12_0_2){
				$out->putUnsignedVarInt(count($this->itemTable));
				foreach($this->itemTable as $entry){
					$out->putString($entry->getStringId());
					$out->putLShort($entry->getNumericId());
					if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_16_100_60){
						$out->putBool($entry->isComponentBased());
					}
				}
			}

			if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_6_0_8){
				$out->putString($this->multiplayerCorrelationId);
				if($out->getProtocol() === ProtocolInfo::PROTOCOL_V1_11_0_7){
					$out->putBool($this->levelSettings->onlySpawnV1Villagers);
				}elseif($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_15_0_51){
					$out->putBool($this->enableNewInventorySystem);
					if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_17_0){
						$out->putString($this->serverSoftwareVersion);
						if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_18_0){
							if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_0){
								$out->put($this->playerActorProperties->getEncodedNbt());
							}
							$out->putLLong($this->blockPaletteChecksum);
							if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_0){
								$out->putUUID($this->worldTemplateId);
								if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_20){
									$out->putBool($this->enableClientSideChunkGeneration);
									if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_19_80){
										$out->putBool($this->blockNetworkIdsAreHashes);
										if($out->getProtocol() >= ProtocolInfo::PROTOCOL_V1_20_0){
											$this->networkPermissions->encode($out);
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

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleStartGame($this);
	}

	public function translate(PacketTranslatorInterface $translator) : ?self{
		return $translator->translateStartGame($this);
	}
}
