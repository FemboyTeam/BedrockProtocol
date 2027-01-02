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

namespace pocketmine\network\mcpe\protocol\pocketedition;

use pocketmine\network\mcpe\protocol\pocketedition\types\EntityIds;
use pocketmine\network\mcpe\protocol\pocketedition\types\EntityNames;

final class EntityNameIdMapping{

	private function __construct(){
		//NOOP
	}

	public const NAME_TO_ID_MAP = [
		EntityNames::NPC => EntityIds::NPC,
		EntityNames::PLAYER => EntityIds::PLAYER,
		EntityNames::WITHER_SKELETON => EntityIds::WITHER_SKELETON,
		EntityNames::HUSK => EntityIds::HUSK,
		EntityNames::STRAY => EntityIds::STRAY,
		EntityNames::WITCH => EntityIds::WITCH,
		EntityNames::ZOMBIE_VILLAGER => EntityIds::ZOMBIE_VILLAGER,
		EntityNames::BLAZE => EntityIds::BLAZE,
		EntityNames::MAGMA_CUBE => EntityIds::MAGMA_CUBE,
		EntityNames::GHAST => EntityIds::GHAST,
		EntityNames::CAVE_SPIDER => EntityIds::CAVE_SPIDER,
		EntityNames::SILVERFISH => EntityIds::SILVERFISH,
		EntityNames::ENDERMAN => EntityIds::ENDERMAN,
		EntityNames::SLIME => EntityIds::SLIME,
		EntityNames::ZOMBIE_PIGMAN => EntityIds::ZOMBIE_PIGMAN,
		EntityNames::SPIDER => EntityIds::SPIDER,
		EntityNames::SKELETON => EntityIds::SKELETON,
		EntityNames::CREEPER => EntityIds::CREEPER,
		EntityNames::ZOMBIE => EntityIds::ZOMBIE,
		EntityNames::SKELETON_HORSE => EntityIds::SKELETON_HORSE,
		EntityNames::MULE => EntityIds::MULE,
		EntityNames::DONKEY => EntityIds::DONKEY,
		EntityNames::DOLPHIN => EntityIds::DOLPHIN,
		EntityNames::TROPICALFISH => EntityIds::TROPICALFISH,
		EntityNames::WOLF => EntityIds::WOLF,
		EntityNames::SQUID => EntityIds::SQUID,
		EntityNames::DROWNED => EntityIds::DROWNED,
		EntityNames::SHEEP => EntityIds::SHEEP,
		EntityNames::MOOSHROOM => EntityIds::MOOSHROOM,
		EntityNames::PANDA => EntityIds::PANDA,
		EntityNames::SALMON => EntityIds::SALMON,
		EntityNames::PIG => EntityIds::PIG,
		EntityNames::VILLAGER => EntityIds::VILLAGER,
		EntityNames::COD => EntityIds::COD,
		EntityNames::PUFFERFISH => EntityIds::PUFFERFISH,
		EntityNames::COW => EntityIds::COW,
		EntityNames::CHICKEN => EntityIds::CHICKEN,
		EntityNames::BALLOON => EntityIds::BALLOON,
		EntityNames::LLAMA => EntityIds::LLAMA,
		EntityNames::IRON_GOLEM => EntityIds::IRON_GOLEM,
		EntityNames::RABBIT => EntityIds::RABBIT,
		EntityNames::SNOW_GOLEM => EntityIds::SNOW_GOLEM,
		EntityNames::BAT => EntityIds::BAT,
		EntityNames::OCELOT => EntityIds::OCELOT,
		EntityNames::HORSE => EntityIds::HORSE,
		EntityNames::CAT => EntityIds::CAT,
		EntityNames::POLAR_BEAR => EntityIds::POLAR_BEAR,
		EntityNames::ZOMBIE_HORSE => EntityIds::ZOMBIE_HORSE,
		EntityNames::TURTLE => EntityIds::TURTLE,
		EntityNames::PARROT => EntityIds::PARROT,
		EntityNames::GUARDIAN => EntityIds::GUARDIAN,
		EntityNames::ELDER_GUARDIAN => EntityIds::ELDER_GUARDIAN,
		EntityNames::VINDICATOR => EntityIds::VINDICATOR,
		EntityNames::WITHER => EntityIds::WITHER,
		EntityNames::ENDER_DRAGON => EntityIds::ENDER_DRAGON,
		EntityNames::SHULKER => EntityIds::SHULKER,
		EntityNames::ENDERMITE => EntityIds::ENDERMITE,
		EntityNames::MINECART => EntityIds::MINECART,
		EntityNames::HOPPER_MINECART => EntityIds::HOPPER_MINECART,
		EntityNames::TNT_MINECART => EntityIds::TNT_MINECART,
		EntityNames::CHEST_MINECART => EntityIds::CHEST_MINECART,
		EntityNames::COMMAND_BLOCK_MINECART => EntityIds::COMMAND_BLOCK_MINECART,
		EntityNames::ARMOR_STAND => EntityIds::ARMOR_STAND,
		EntityNames::ITEM => EntityIds::ITEM,
		EntityNames::TNT => EntityIds::TNT,
		EntityNames::FALLING_BLOCK => EntityIds::FALLING_BLOCK,
		EntityNames::XP_BOTTLE => EntityIds::XP_BOTTLE,
		EntityNames::XP_ORB => EntityIds::XP_ORB,
		EntityNames::EYE_OF_ENDER_SIGNAL => EntityIds::EYE_OF_ENDER_SIGNAL,
		EntityNames::ENDER_CRYSTAL => EntityIds::ENDER_CRYSTAL,
		EntityNames::SHULKER_BULLET => EntityIds::SHULKER_BULLET,
		EntityNames::FISHING_HOOK => EntityIds::FISHING_HOOK,
		EntityNames::DRAGON_FIREBALL => EntityIds::DRAGON_FIREBALL,
		EntityNames::ARROW => EntityIds::ARROW,
		EntityNames::SNOWBALL => EntityIds::SNOWBALL,
		EntityNames::EGG => EntityIds::EGG,
		EntityNames::PAINTING => EntityIds::PAINTING,
		EntityNames::THROWN_TRIDENT => EntityIds::THROWN_TRIDENT,
		EntityNames::FIREBALL => EntityIds::FIREBALL,
		EntityNames::SPLASH_POTION => EntityIds::SPLASH_POTION,
		EntityNames::ENDER_PEARL => EntityIds::ENDER_PEARL,
		EntityNames::LEASH_KNOT => EntityIds::LEASH_KNOT,
		EntityNames::WITHER_SKULL => EntityIds::WITHER_SKULL,
		EntityNames::WITHER_SKULL_DANGEROUS => EntityIds::WITHER_SKULL_DANGEROUS,
		EntityNames::BOAT => EntityIds::BOAT,
		EntityNames::LIGHTNING_BOLT => EntityIds::LIGHTNING_BOLT,
		EntityNames::SMALL_FIREBALL => EntityIds::SMALL_FIREBALL,
		EntityNames::LLAMA_SPIT => EntityIds::LLAMA_SPIT,
		EntityNames::AREA_EFFECT_CLOUD => EntityIds::AREA_EFFECT_CLOUD,
		EntityNames::LINGERING_POTION => EntityIds::LINGERING_POTION,
		EntityNames::FIREWORKS_ROCKET => EntityIds::FIREWORKS_ROCKET,
		EntityNames::EVOCATION_FANG => EntityIds::EVOCATION_FANG,
		EntityNames::EVOCATION_ILLAGER => EntityIds::EVOCATION_ILLAGER,
		EntityNames::VEX => EntityIds::VEX,
		EntityNames::AGENT => EntityIds::AGENT,
		EntityNames::ICE_BOMB => EntityIds::ICE_BOMB,
		EntityNames::PHANTOM => EntityIds::PHANTOM,
		EntityNames::TRIPOD_CAMERA => EntityIds::TRIPOD_CAMERA
	];

	public const ID_TO_NAME_MAP = [
		EntityIds::NPC => EntityNames::NPC,
		EntityIds::PLAYER => EntityNames::PLAYER,
		EntityIds::WITHER_SKELETON => EntityNames::WITHER_SKELETON,
		EntityIds::HUSK => EntityNames::HUSK,
		EntityIds::STRAY => EntityNames::STRAY,
		EntityIds::WITCH => EntityNames::WITCH,
		EntityIds::ZOMBIE_VILLAGER => EntityNames::ZOMBIE_VILLAGER,
		EntityIds::BLAZE => EntityNames::BLAZE,
		EntityIds::MAGMA_CUBE => EntityNames::MAGMA_CUBE,
		EntityIds::GHAST => EntityNames::GHAST,
		EntityIds::CAVE_SPIDER => EntityNames::CAVE_SPIDER,
		EntityIds::SILVERFISH => EntityNames::SILVERFISH,
		EntityIds::ENDERMAN => EntityNames::ENDERMAN,
		EntityIds::SLIME => EntityNames::SLIME,
		EntityIds::ZOMBIE_PIGMAN => EntityNames::ZOMBIE_PIGMAN,
		EntityIds::SPIDER => EntityNames::SPIDER,
		EntityIds::SKELETON => EntityNames::SKELETON,
		EntityIds::CREEPER => EntityNames::CREEPER,
		EntityIds::ZOMBIE => EntityNames::ZOMBIE,
		EntityIds::SKELETON_HORSE => EntityNames::SKELETON_HORSE,
		EntityIds::MULE => EntityNames::MULE,
		EntityIds::DONKEY => EntityNames::DONKEY,
		EntityIds::DOLPHIN => EntityNames::DOLPHIN,
		EntityIds::TROPICALFISH => EntityNames::TROPICALFISH,
		EntityIds::WOLF => EntityNames::WOLF,
		EntityIds::SQUID => EntityNames::SQUID,
		EntityIds::DROWNED => EntityNames::DROWNED,
		EntityIds::SHEEP => EntityNames::SHEEP,
		EntityIds::MOOSHROOM => EntityNames::MOOSHROOM,
		EntityIds::PANDA => EntityNames::PANDA,
		EntityIds::SALMON => EntityNames::SALMON,
		EntityIds::PIG => EntityNames::PIG,
		EntityIds::VILLAGER => EntityNames::VILLAGER,
		EntityIds::COD => EntityNames::COD,
		EntityIds::PUFFERFISH => EntityNames::PUFFERFISH,
		EntityIds::COW => EntityNames::COW,
		EntityIds::CHICKEN => EntityNames::CHICKEN,
		EntityIds::BALLOON => EntityNames::BALLOON,
		EntityIds::LLAMA => EntityNames::LLAMA,
		EntityIds::IRON_GOLEM => EntityNames::IRON_GOLEM,
		EntityIds::RABBIT => EntityNames::RABBIT,
		EntityIds::SNOW_GOLEM => EntityNames::SNOW_GOLEM,
		EntityIds::BAT => EntityNames::BAT,
		EntityIds::OCELOT => EntityNames::OCELOT,
		EntityIds::HORSE => EntityNames::HORSE,
		EntityIds::CAT => EntityNames::CAT,
		EntityIds::POLAR_BEAR => EntityNames::POLAR_BEAR,
		EntityIds::ZOMBIE_HORSE => EntityNames::ZOMBIE_HORSE,
		EntityIds::TURTLE => EntityNames::TURTLE,
		EntityIds::PARROT => EntityNames::PARROT,
		EntityIds::GUARDIAN => EntityNames::GUARDIAN,
		EntityIds::ELDER_GUARDIAN => EntityNames::ELDER_GUARDIAN,
		EntityIds::VINDICATOR => EntityNames::VINDICATOR,
		EntityIds::WITHER => EntityNames::WITHER,
		EntityIds::ENDER_DRAGON => EntityNames::ENDER_DRAGON,
		EntityIds::SHULKER => EntityNames::SHULKER,
		EntityIds::ENDERMITE => EntityNames::ENDERMITE,
		EntityIds::MINECART => EntityNames::MINECART,
		EntityIds::HOPPER_MINECART => EntityNames::HOPPER_MINECART,
		EntityIds::TNT_MINECART => EntityNames::TNT_MINECART,
		EntityIds::CHEST_MINECART => EntityNames::CHEST_MINECART,
		EntityIds::COMMAND_BLOCK_MINECART => EntityNames::COMMAND_BLOCK_MINECART,
		EntityIds::ARMOR_STAND => EntityNames::ARMOR_STAND,
		EntityIds::ITEM => EntityNames::ITEM,
		EntityIds::TNT => EntityNames::TNT,
		EntityIds::FALLING_BLOCK => EntityNames::FALLING_BLOCK,
		EntityIds::XP_BOTTLE => EntityNames::XP_BOTTLE,
		EntityIds::XP_ORB => EntityNames::XP_ORB,
		EntityIds::EYE_OF_ENDER_SIGNAL => EntityNames::EYE_OF_ENDER_SIGNAL,
		EntityIds::ENDER_CRYSTAL => EntityNames::ENDER_CRYSTAL,
		EntityIds::SHULKER_BULLET => EntityNames::SHULKER_BULLET,
		EntityIds::FISHING_HOOK => EntityNames::FISHING_HOOK,
		EntityIds::DRAGON_FIREBALL => EntityNames::DRAGON_FIREBALL,
		EntityIds::ARROW => EntityNames::ARROW,
		EntityIds::SNOWBALL => EntityNames::SNOWBALL,
		EntityIds::EGG => EntityNames::EGG,
		EntityIds::PAINTING => EntityNames::PAINTING,
		EntityIds::THROWN_TRIDENT => EntityNames::THROWN_TRIDENT,
		EntityIds::FIREBALL => EntityNames::FIREBALL,
		EntityIds::SPLASH_POTION => EntityNames::SPLASH_POTION,
		EntityIds::ENDER_PEARL => EntityNames::ENDER_PEARL,
		EntityIds::LEASH_KNOT => EntityNames::LEASH_KNOT,
		EntityIds::WITHER_SKULL => EntityNames::WITHER_SKULL,
		EntityIds::WITHER_SKULL_DANGEROUS => EntityNames::WITHER_SKULL_DANGEROUS,
		EntityIds::BOAT => EntityNames::BOAT,
		EntityIds::LIGHTNING_BOLT => EntityNames::LIGHTNING_BOLT,
		EntityIds::SMALL_FIREBALL => EntityNames::SMALL_FIREBALL,
		EntityIds::LLAMA_SPIT => EntityNames::LLAMA_SPIT,
		EntityIds::AREA_EFFECT_CLOUD => EntityNames::AREA_EFFECT_CLOUD,
		EntityIds::LINGERING_POTION => EntityNames::LINGERING_POTION,
		EntityIds::FIREWORKS_ROCKET => EntityNames::FIREWORKS_ROCKET,
		EntityIds::EVOCATION_FANG => EntityNames::EVOCATION_FANG,
		EntityIds::EVOCATION_ILLAGER => EntityNames::EVOCATION_ILLAGER,
		EntityIds::VEX => EntityNames::VEX,
		EntityIds::AGENT => EntityNames::AGENT,
		EntityIds::ICE_BOMB => EntityNames::ICE_BOMB,
		EntityIds::PHANTOM => EntityNames::PHANTOM,
		EntityIds::TRIPOD_CAMERA => EntityNames::TRIPOD_CAMERA
	];

	public static function nameToId(string $name) : ?int{
		return self::NAME_TO_ID_MAP[$name] ?? null;
	}

	public static function idToName(int $id) : ?string{
		return self::ID_TO_NAME_MAP[$id] ?? null;
	}
}
