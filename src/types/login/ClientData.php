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

namespace pocketmine\network\mcpe\protocol\types\login;

/**
 * Model class for LoginPacket JSON data for JsonMapper
 */
final class ClientData{

	/**
	 * @var ClientDataAnimationFrame[]
	 * >= ProtocolInfo::PROTOCOL_V1_13_0_1
	 */
	public array $AnimatedImageData;

	/** >= ProtocolInfo::PROTOCOL_V1_16_0_53 */
	public string $ArmSize;

	/** @required */
	public string $CapeData;

	/** >= ProtocolInfo::PROTOCOL_V1_13_0_1 */
	public string $CapeId;

	/** >= ProtocolInfo::PROTOCOL_V1_13_0_1 */
	public int $CapeImageHeight;

	/** >= ProtocolInfo::PROTOCOL_V1_13_0_1 */
	public int $CapeImageWidth;

	/** >= ProtocolInfo::PROTOCOL_V1_13_0_1 */
	public bool $CapeOnClassicSkin;

	/** @required */
	public int $ClientRandomId;

	/** >= ProtocolInfo::PROTOCOL_V1_19_80 */
	public bool $CompatibleWithClientSideChunkGen;

	/** @required */
	public int $CurrentInputMode;

	/** @required */
	public int $DefaultInputMode;

	/** >= ProtocolInfo::PROTOCOL_V1_6_0_8 */
	public string $DeviceId;

	/** @required */
	public string $DeviceModel;

	/** @required */
	public int $DeviceOS;

	/** @required */
	public string $GameVersion;

	/** @required */
	public int $GuiScale;

	/** >= ProtocolInfo::PROTOCOL_V1_19_10 */
	public bool $IsEditorMode;

	/** @required */
	public string $LanguageCode;

	/** >= ProtocolInfo::PROTOCOL_V1_19_63 */
	public bool $OverrideSkin;

	/**
	 * @var ClientDataPersonaSkinPiece[]
	 * >= ProtocolInfo::PROTOCOL_V1_16_0_53
	 */
	public array $PersonaPieces;

	/** >= ProtocolInfo::PROTOCOL_V1_13_0_1 */
	public bool $PersonaSkin;

	/**
	 * @var ClientDataPersonaPieceTintColor[]
	 * >= ProtocolInfo::PROTOCOL_V1_16_0_53
	 */
	public array $PieceTintColors;

	/** @required */
	public string $PlatformOfflineId;

	/** @required */
	public string $PlatformOnlineId;

	public string $PlatformUserId = ""; //xbox-only, apparently

	/** >= ProtocolInfo::PROTOCOL_V1_16_210_54 */
	public string $PlayFabId;

	/** >= ProtocolInfo::PROTOCOL_V1_2_20_1 */
	public bool $PremiumSkin = false;

	/** @required */
	public string $SelfSignedId;

	/** @required */
	public string $ServerAddress;

	/** >= ProtocolInfo::PROTOCOL_V1_13_0_1 */
	public string $SkinAnimationData;

	/** >= ProtocolInfo::PROTOCOL_V1_16_0_53 */
	public string $SkinColor;

	/** @required */
	public string $SkinData;

	/** < ProtocolInfo::PROTOCOL_V1_13_0_1 */
	public string $SkinGeometry;

	/** >= ProtocolInfo::PROTOCOL_V1_13_0_1 */
	public string $SkinGeometryData;

	/** >= ProtocolInfo::PROTOCOL_V1_17_30 */
	public string $SkinGeometryDataEngineVersion;

	/** @required */
	public string $SkinId;

	/** >= ProtocolInfo::PROTOCOL_V1_13_0_1 */
	public int $SkinImageHeight;

	/** >= ProtocolInfo::PROTOCOL_V1_13_0_1 */
	public int $SkinImageWidth;

	/** < ProtocolInfo::PROTOCOL_V1_13_0_1 */
	public string $SkinGeometryName;

	/** >= ProtocolInfo::PROTOCOL_V1_13_0_1 */
	public string $SkinResourcePatch;

	/** @required */
	public string $ThirdPartyName;

	/** >= ProtocolInfo::PROTOCOL_V1_13_0_1 */
	public bool $ThirdPartyNameOnly;

	/** >= ProtocolInfo::PROTOCOL_V1_19_20 */
	public bool $TrustedSkin;

	/** @required */
	public int $UIProfile;
}
