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

use pocketmine\network\mcpe\protocol\types\PacketIds;

/**
 * Version numbers for the current Minecraft PE protocol
 */
final class ProtocolInfo extends PacketIds{

	/**
	 * NOTE TO DEVELOPERS
	 * Do not waste your time or ours submitting pull requests changing game and/or protocol version numbers.
	 * Pull requests changing game and/or protocol version numbers will be closed.
	 *
	 * This file is generated automatically, do not edit it manually.
	 */

	/** Actual Minecraft: PE protocol version */
	public const CURRENT_PROTOCOL = self::PROTOCOL_V1_20_50;

	/** Actual supported protocols */
	public const SUPPORTED_PROTOCOLS = [
		self::CURRENT_PROTOCOL,
		self::PROTOCOL_V1_20_40,
		self::PROTOCOL_V1_20_30,
		self::PROTOCOL_V1_20_10,
		self::PROTOCOL_V1_20_0,
		self::PROTOCOL_V1_19_80,
		self::PROTOCOL_V1_19_70,
		self::PROTOCOL_V1_19_63,
		self::PROTOCOL_V1_19_60,
		self::PROTOCOL_V1_19_50,
		self::PROTOCOL_V1_19_40,
		self::PROTOCOL_V1_19_30,
		self::PROTOCOL_V1_19_21,
		self::PROTOCOL_V1_19_20,
		self::PROTOCOL_V1_19_10,
		self::PROTOCOL_V1_19_0,
		self::PROTOCOL_V1_18_30,
		self::PROTOCOL_V1_18_10,
		self::PROTOCOL_V1_18_0,
		self::PROTOCOL_V1_17_40,
		self::PROTOCOL_V1_17_30,
		self::PROTOCOL_V1_17_10,
		self::PROTOCOL_V1_17_0,
		self::PROTOCOL_V1_16_220_52,
		self::PROTOCOL_V1_16_220_51,
		self::PROTOCOL_V1_16_220_50,
		self::PROTOCOL_V1_16_210_58,
		self::PROTOCOL_V1_16_210_56,
		self::PROTOCOL_V1_16_210_54,
		self::PROTOCOL_V1_16_210_53,
		self::PROTOCOL_V1_16_210_50,
		self::PROTOCOL_V1_16_200_56,
		self::PROTOCOL_V1_16_200_52,
		self::PROTOCOL_V1_16_200_50,
		self::PROTOCOL_V1_16_100_60,
		self::PROTOCOL_V1_16_100_59,
		self::PROTOCOL_V1_16_100_58,
		self::PROTOCOL_V1_16_100_57,
		self::PROTOCOL_V1_16_100_56,
		self::PROTOCOL_V1_16_100_55,
		self::PROTOCOL_V1_16_100_54,
		self::PROTOCOL_V1_16_100_53,
		self::PROTOCOL_V1_16_100_52,
		self::PROTOCOL_V1_16_100_51,
		self::PROTOCOL_V1_16_100_50,
		self::PROTOCOL_V1_16_20_53,
		self::PROTOCOL_V1_16_0_64,
		self::PROTOCOL_V1_16_0_63,
		self::PROTOCOL_V1_16_0_61,
		self::PROTOCOL_V1_16_0_60,
		self::PROTOCOL_V1_16_0_57,
		self::PROTOCOL_V1_16_0_55,
		self::PROTOCOL_V1_16_0_53,
		self::PROTOCOL_V1_16_0_51,
		self::PROTOCOL_V1_15_0_56,
		self::PROTOCOL_V1_15_0_55,
		self::PROTOCOL_V1_15_0_54,
		self::PROTOCOL_V1_15_0_53,
		self::PROTOCOL_V1_15_0_51,
		self::PROTOCOL_V1_15_0_8,
		self::PROTOCOL_V1_14_0_1,
		self::PROTOCOL_V1_14_0,
		self::PROTOCOL_V1_13_0_16,
		self::PROTOCOL_V1_13_0_15,
		self::PROTOCOL_V1_13_0_12,
		self::PROTOCOL_V1_13_0_7,
		self::PROTOCOL_V1_13_0_4,
		self::PROTOCOL_V1_13_0_1,
		self::PROTOCOL_V1_12_0_3,
		self::PROTOCOL_V1_12_0_2,
		self::PROTOCOL_V1_11_0_7,
		self::PROTOCOL_V1_11_0_5,
		self::PROTOCOL_V1_11_0_4,
		self::PROTOCOL_V1_11_0_3,
		self::PROTOCOL_V1_11_0_1,
		self::PROTOCOL_V1_10_0,
		self::PROTOCOL_V1_10_0_3,
		self::PROTOCOL_V1_9_0_3,
		self::PROTOCOL_V1_9_0_2,
		self::PROTOCOL_V1_9_0_0,
		self::PROTOCOL_V1_8_0,
		self::PROTOCOL_V1_8_0_11,
		self::PROTOCOL_V1_8_0_9,
		self::PROTOCOL_V1_8_0_4,
		self::PROTOCOL_V1_7_0_5,
		self::PROTOCOL_V1_7_0_2,
		self::PROTOCOL_V1_6_0_8,
		self::PROTOCOL_V1_6_0_5,
		self::PROTOCOL_V1_6_0_1,
		self::PROTOCOL_V1_5_0_10,
		self::PROTOCOL_V1_5_0_7,
		self::PROTOCOL_V1_5_0_1,
		self::PROTOCOL_V1_5_0_0,
		self::PROTOCOL_V1_4_0
	];

	// 1.20
	public const PROTOCOL_V1_20_50 = 630;
	public const PROTOCOL_V1_20_40 = 622;
	public const PROTOCOL_V1_20_30 = 618;
	public const PROTOCOL_V1_20_10 = 594;
	public const PROTOCOL_V1_20_0 = 589;

	// 1.19
	public const PROTOCOL_V1_19_80 = 582;
	public const PROTOCOL_V1_19_70 = 575;
	public const PROTOCOL_V1_19_63 = 568;
	public const PROTOCOL_V1_19_60 = 567;
	public const PROTOCOL_V1_19_50 = 560;
	public const PROTOCOL_V1_19_40 = 557;
	public const PROTOCOL_V1_19_30 = 554;
	public const PROTOCOL_V1_19_21 = 545;
	public const PROTOCOL_V1_19_20 = 544;
	public const PROTOCOL_V1_19_10 = 534;
	public const PROTOCOL_V1_19_0 = 527;

	// 1.18
	public const PROTOCOL_V1_18_30 = 503;
	public const PROTOCOL_V1_18_10 = 486;
	public const PROTOCOL_V1_18_0 = 475;

	// 1.17
	public const PROTOCOL_V1_17_40 = 471;
	public const PROTOCOL_V1_17_30 = 465;
	public const PROTOCOL_V1_17_10 = 448;
	public const PROTOCOL_V1_17_0 = 440;

	// 1.16
	public const PROTOCOL_V1_16_220_52 = 431;
	public const PROTOCOL_V1_16_220_51 = 430;
	public const PROTOCOL_V1_16_220_50 = 429;
	public const PROTOCOL_V1_16_210_58 = 428;
	public const PROTOCOL_V1_16_210_56 = 427;
	public const PROTOCOL_V1_16_210_54 = 425;
	public const PROTOCOL_V1_16_210_53 = 424;
	public const PROTOCOL_V1_16_210_50 = 423;
	public const PROTOCOL_V1_16_200_56 = 422;
	public const PROTOCOL_V1_16_200_52 = 421;
	public const PROTOCOL_V1_16_200_50 = 420;
	public const PROTOCOL_V1_16_100_60 = 419;
	public const PROTOCOL_V1_16_100_59 = 418;
	public const PROTOCOL_V1_16_100_58 = 417;
	public const PROTOCOL_V1_16_100_57 = 416;
	public const PROTOCOL_V1_16_100_56 = 415;
	public const PROTOCOL_V1_16_100_55 = 414;
	public const PROTOCOL_V1_16_100_54 = 413;
	public const PROTOCOL_V1_16_100_53 = 412;
	public const PROTOCOL_V1_16_100_52 = 411;
	public const PROTOCOL_V1_16_100_51 = 410;
	public const PROTOCOL_V1_16_100_50 = 409;
	public const PROTOCOL_V1_16_20_53 = 408;
	public const PROTOCOL_V1_16_0_64 = 407;
	public const PROTOCOL_V1_16_0_63 = 406;
	public const PROTOCOL_V1_16_0_61 = 405;
	public const PROTOCOL_V1_16_0_60 = 404;
	public const PROTOCOL_V1_16_0_57 = 403;
	public const PROTOCOL_V1_16_0_55 = 402;
	public const PROTOCOL_V1_16_0_53 = 401;
	public const PROTOCOL_V1_16_0_51 = 400;

	// 1.15
	public const PROTOCOL_V1_15_0_56 = 396;
	public const PROTOCOL_V1_15_0_55 = 395;
	public const PROTOCOL_V1_15_0_54 = 394;
	public const PROTOCOL_V1_15_0_53 = 393;
	public const PROTOCOL_V1_15_0_51 = 392;
	public const PROTOCOL_V1_15_0_8 = 391;

	// 1.14
	public const PROTOCOL_V1_14_0_1 = 390;
	public const PROTOCOL_V1_14_0 = 389;

	// 1.13
	public const PROTOCOL_V1_13_0_16 = 388;
	public const PROTOCOL_V1_13_0_15 = 387;
	public const PROTOCOL_V1_13_0_12 = 386;
	public const PROTOCOL_V1_13_0_7 = 385;
	public const PROTOCOL_V1_13_0_4 = 371;
	public const PROTOCOL_V1_13_0_1 = 370;

	// 1.12
	public const PROTOCOL_V1_12_0_3 = 361;
	public const PROTOCOL_V1_12_0_2 = 360;

	// 1.11
	public const PROTOCOL_V1_11_0_7 = 354;
	public const PROTOCOL_V1_11_0_5 = 353;
	public const PROTOCOL_V1_11_0_4 = 352;
	public const PROTOCOL_V1_11_0_3 = 351;
	public const PROTOCOL_V1_11_0_1 = 350;

	// 1.10
	public const PROTOCOL_V1_10_0 = 342;
	public const PROTOCOL_V1_10_0_3 = 340;

	// 1.9
	public const PROTOCOL_V1_9_0_3 = 332;
	public const PROTOCOL_V1_9_0_2 = 331;
	public const PROTOCOL_V1_9_0_0 = 330;

	// 1.8
	public const PROTOCOL_V1_8_0 = 313;
	public const PROTOCOL_V1_8_0_11 = 312;
	public const PROTOCOL_V1_8_0_9 = 311;
	public const PROTOCOL_V1_8_0_4 = 310;

	// 1.7
	public const PROTOCOL_V1_7_0_5 = 291;
	public const PROTOCOL_V1_7_0_2 = 290;

	// 1.6
	public const PROTOCOL_V1_6_0_8 = 282;
	public const PROTOCOL_V1_6_0_5 = 281;
	public const PROTOCOL_V1_6_0_1 = 280;

	// 1.5
	public const PROTOCOL_V1_5_0_10 = 274;
	public const PROTOCOL_V1_5_0_7 = 273;
	public const PROTOCOL_V1_5_0_1 = 271;
	public const PROTOCOL_V1_5_0_0 = 270;

	// 1.4
	public const PROTOCOL_V1_4_0 = 261;

	/** Current Minecraft PE version reported by the server. This is usually the earliest currently supported version. */
	public const MINECRAFT_VERSION = '1.4.0 - 1.20.50';
	/** Version number sent to clients in ping responses. */
	public const MINECRAFT_VERSION_NETWORK = '1.20.50';
}
