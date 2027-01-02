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

namespace pocketmine\network\mcpe\protocol\pocketedition\types;

final class EntityNames{

	private function __construct(){
		//NOOP
	}

	public const CHICKEN = "minecraft:chicken";
	public const COW = "minecraft:cow";
	public const PIG = "minecraft:pig";
	public const SHEEP = "minecraft:sheep";
	public const WOLF = "minecraft:wolf";
	public const VILLAGER = "minecraft:villager";
	public const MOOSHROOM = "minecraft:mooshroom";
	public const SQUID = "minecraft:squid";
	public const RABBIT = "minecraft:rabbit";
	public const BAT = "minecraft:bat";
	public const IRON_GOLEM = "minecraft:iron_golem";
	public const SNOW_GOLEM = "minecraft:snow_golem";
	public const OCELOT = "minecraft:ocelot";
	public const HORSE = "minecraft:horse";
	public const DONKEY = "minecraft:donkey";
	public const MULE = "minecraft:mule";
	public const SKELETON_HORSE = "minecraft:skeleton_horse";
	public const ZOMBIE_HORSE = "minecraft:zombie_horse";
	public const POLAR_BEAR = "minecraft:polar_bear";
	public const LLAMA = "minecraft:llama";
	public const PARROT = "minecraft:parrot";
	public const DOLPHIN = "minecraft:dolphin";
	public const ZOMBIE = "minecraft:zombie";
	public const CREEPER = "minecraft:creeper";
	public const SKELETON = "minecraft:skeleton";
	public const SPIDER = "minecraft:spider";
	public const ZOMBIE_PIGMAN = "minecraft:zombie_pigman";
	public const SLIME = "minecraft:slime";
	public const ENDERMAN = "minecraft:enderman";
	public const SILVERFISH = "minecraft:silverfish";
	public const CAVE_SPIDER = "minecraft:cave_spider";
	public const GHAST = "minecraft:ghast";
	public const MAGMA_CUBE = "minecraft:magma_cube";
	public const BLAZE = "minecraft:blaze";
	public const ZOMBIE_VILLAGER = "minecraft:zombie_villager";
	public const WITCH = "minecraft:witch";
	public const STRAY = "minecraft:stray";
	public const HUSK = "minecraft:husk";
	public const WITHER_SKELETON = "minecraft:wither_skeleton";
	public const GUARDIAN = "minecraft:guardian";
	public const ELDER_GUARDIAN = "minecraft:elder_guardian";
	public const NPC = "minecraft:npc";
	public const WITHER = "minecraft:wither";
	public const ENDER_DRAGON = "minecraft:ender_dragon";
	public const SHULKER = "minecraft:shulker";
	public const ENDERMITE = "minecraft:endermite";
	public const AGENT = "minecraft:agent";
	public const LEARN_TO_CODE_MASCOT = "minecraft:agent";
	public const VINDICATOR = "minecraft:vindicator";
	public const PHANTOM = "minecraft:phantom";

	public const ARMOR_STAND = "minecraft:armor_stand";
	public const TRIPOD_CAMERA = "minecraft:tripod_camera";
	public const PLAYER = "minecraft:player";
	public const ITEM = "minecraft:item";
	public const TNT = "minecraft:tnt";
	public const FALLING_BLOCK = "minecraft:falling_block";
	public const MOVING_BLOCK = "minecraft:moving_block";
	public const XP_BOTTLE = "minecraft:xp_bottle";
	public const XP_ORB = "minecraft:xp_orb";
	public const EYE_OF_ENDER_SIGNAL = "minecraft:eye_of_ender_signal";
	public const ENDER_CRYSTAL = "minecraft:ender_crystal";
	public const FIREWORKS_ROCKET = "minecraft:fireworks_rocket";
	public const THROWN_TRIDENT = "minecraft:thrown_trident";
	public const TRIDENT = "minecraft:thrown_trident";
	public const TURTLE = "minecraft:turtle";
	public const CAT = "minecraft:cat";
	public const SHULKER_BULLET = "minecraft:shulker_bullet";
	public const FISHING_HOOK = "minecraft:fishing_hook";
	public const CHALKBOARD = "minecraft:chalkboard";
	public const DRAGON_FIREBALL = "minecraft:dragon_fireball";
	public const ARROW = "minecraft:arrow";
	public const SNOWBALL = "minecraft:snowball";
	public const EGG = "minecraft:egg";
	public const PAINTING = "minecraft:painting";
	public const MINECART = "minecraft:minecart";
	public const FIREBALL = "minecraft:fireball";
	public const LARGE_FIREBALL = "minecraft:fireball";
	public const SPLASH_POTION = "minecraft:splash_potion";
	public const ENDER_PEARL = "minecraft:ender_pearl";
	public const LEASH_KNOT = "minecraft:leash_knot";
	public const WITHER_SKULL = "minecraft:wither_skull";
	public const BOAT = "minecraft:boat";
	public const WITHER_SKULL_DANGEROUS = "minecraft:wither_skull_dangerous";
	public const LIGHTNING_BOLT = "minecraft:lightning_bolt";
	public const SMALL_FIREBALL = "minecraft:small_fireball";
	public const AREA_EFFECT_CLOUD = "minecraft:area_effect_cloud";
	public const HOPPER_MINECART = "minecraft:hopper_minecart";
	public const TNT_MINECART = "minecraft:tnt_minecart";
	public const CHEST_MINECART = "minecraft:chest_minecart";

	public const COMMAND_BLOCK_MINECART = "minecraft:command_block_minecart";
	public const LINGERING_POTION = "minecraft:lingering_potion";
	public const LLAMA_SPIT = "minecraft:llama_spit";
	public const EVOCATION_FANG = "minecraft:evocation_fang";
	public const EVOCATION_ILLAGER = "minecraft:evocation_illager";
	public const VEX = "minecraft:vex";
	public const ICE_BOMB = "minecraft:ice_bomb";
	public const BALLOON = "minecraft:balloon";
	public const PUFFERFISH = "minecraft:pufferfish";
	public const SALMON = "minecraft:salmon";
	public const DROWNED = "minecraft:drowned";
	public const TROPICALFISH = "minecraft:tropicalfish";
	public const TROPICAL_FISH = "minecraft:tropicalfish";
	public const COD = "minecraft:cod";
	public const FISH = "minecraft:cod";
	public const PANDA = "minecraft:panda";
}
