<?php

namespace FriendsOfRedaxo\SearchIt\Helper;

use rex_socket;

/**
 * Direct-connection socket: bypasses the global socket_proxy setting from config.yml.
 *
 * This class is intentionally empty. rex_socket::factory() only applies the
 * global socket_proxy when static::class === rex_socket::class; for any
 * subclass the proxy is skipped, which is exactly what we want for the
 * destinations listed in the addon's proxy_ignore setting.
 */
class SearchItDirectSocket extends rex_socket
{
}
