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

namespace pocketmine\network\mcpe\protocol\mapping\metadata\constants\flags;

final class EntityMetadataFlags270{

	private function __construct(){
		//NOOP
	}

	public const ONFIRE = 0;
	public const SNEAKING = 1;
	public const RIDING = 2;
	public const SPRINTING = 3;
	public const ACTION = 4;
	public const INVISIBLE = 5;
	public const TEMPTED = 6;
	public const INLOVE = 7;
	public const SADDLED = 8;
	public const POWERED = 9;
	public const IGNITED = 10;
	public const BABY = 11;
	public const CONVERTING = 12;
	public const CRITICAL = 13;
	public const CAN_SHOW_NAMETAG = 14;
	public const ALWAYS_SHOW_NAMETAG = 15;
	public const IMMOBILE = 16, NO_AI = 16;
	public const SILENT = 17;
	public const WALLCLIMBING = 18;
	public const CAN_CLIMB = 19;
	public const SWIMMER = 20;
	public const CAN_FLY = 21;
	public const WALKER = 22;
	public const RESTING = 23;
	public const SITTING = 24;
	public const ANGRY = 25;
	public const INTERESTED = 26;
	public const CHARGED = 27;
	public const TAMED = 28;
	public const LEASHED = 29;
	public const SHEARED = 30;
	public const GLIDING = 31;
	public const ELDER = 32;
	public const MOVING = 33;
	public const BREATHING = 34;
	public const CHESTED = 35;
	public const STACKABLE = 36;
	public const SHOWBASE = 37;
	public const REARING = 38;
	public const VIBRATING = 39;
	public const IDLING = 40;
	public const EVOKER_SPELL = 41;
	public const CHARGE_ATTACK = 42;
	public const WASD_CONTROLLED = 43;
	public const CAN_POWER_JUMP = 44;
	public const LINGER = 45;
	public const HAS_COLLISION = 46;
	public const AFFECTED_BY_GRAVITY = 47;
	public const FIRE_IMMUNE = 48;
	public const DANCING = 49;
	public const ENCHANTED = 50;
	public const SHOW_TRIDENT_ROPE = 51; // tridents show an animated rope when enchanted with loyalty after they are thrown and return to their owner. To be combined with DATA_OWNER_EID
	public const CONTAINER_PRIVATE = 52; //inventory is private, doesn't drop contents when killed if true
	public const TRANSFORMING = 53;
	public const SPIN_ATTACK = 54;
	public const SWIMMING = 55;
	public const BRIBED = 56; //dolphins have this set when they go to find treasure for the player
}
