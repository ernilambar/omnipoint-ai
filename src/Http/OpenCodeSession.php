<?php
/**
 * OpenCode session header.
 *
 * @package Nilambar\OmnipointAi
 */

declare( strict_types=1 );

namespace Nilambar\OmnipointAi\Http;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds the session header required by the OpenCode Go API.
 *
 * OpenCode Go requires `x-opencode-session` with a stable identifier per
 * conversation so requests can be routed to the same backend and prompt
 * caches can be reused. The header is only sent to OpenCode endpoints, as
 * other OpenAI-compatible providers neither need nor expect it.
 *
 * @since 1.0.5
 */
class OpenCodeSession {

	const HEADER_NAME    = 'x-opencode-session';
	const SESSION_PREFIX = 'ses_';
	const OPENCODE_HOST  = 'opencode.ai';

	/**
	 * Adds the session header when the request targets OpenCode.
	 *
	 * @since 1.0.5
	 *
	 * @param array<string, string|list<string>> $headers Request headers.
	 * @param string                             $url     Full request URL.
	 * @param string|array<string, mixed>|null   $data    Request data.
	 * @return array<string, string|list<string>> Filtered headers.
	 */
	public static function add_header( array $headers, string $url, $data = null ): array {
		if ( ! self::is_opencode_url( $url ) ) {
			return $headers;
		}

		$messages = [];

		if ( is_array( $data ) && isset( $data['messages'] ) && is_array( $data['messages'] ) ) {
			$messages = $data['messages'];
		}

		$headers[ self::HEADER_NAME ] = self::get_session_id( $messages );

		return $headers;
	}

	/**
	 * Checks whether a URL targets the OpenCode API.
	 *
	 * @since 1.0.5
	 *
	 * @param string $url URL to check.
	 * @return bool Whether the URL targets OpenCode.
	 */
	public static function is_opencode_url( string $url ): bool {
		$host = wp_parse_url( $url, PHP_URL_HOST );

		if ( ! is_string( $host ) || '' === $host ) {
			return false;
		}

		$host        = strtolower( $host );
		$suffix      = '.' . self::OPENCODE_HOST;
		$host_suffix = substr( $host, -strlen( $suffix ) );

		return self::OPENCODE_HOST === $host || $host_suffix === $suffix;
	}

	/**
	 * Builds a stable session ID for a conversation.
	 *
	 * The first user message identifies the conversation. Chat history keeps
	 * that message across turns, so the same conversation always maps to the
	 * same ID. Sites without chat history can supply their own conversation
	 * identifier through the `omnipoint_ai_opencode_session_seed` filter.
	 *
	 * @since 1.0.5
	 *
	 * @param array<int, array<string, mixed>> $messages OpenAI-format messages.
	 * @return string Session ID.
	 */
	public static function get_session_id( array $messages ): string {
		$seed = self::get_conversation_seed( $messages );

		/**
		 * Filters the seed used to derive the OpenCode session ID.
		 *
		 * Return an app-specific conversation identifier to keep one session
		 * per conversation when prompts do not carry chat history.
		 *
		 * @since 1.0.5
		 *
		 * @param string                           $seed     Default seed.
		 * @param array<int, array<string, mixed>> $messages Request messages.
		 */
		$seed = (string) apply_filters( 'omnipoint_ai_opencode_session_seed', $seed, $messages );

		return self::SESSION_PREFIX . substr( hash( 'sha256', $seed ), 0, 32 );
	}

	/**
	 * Builds the default seed from the site, user, and first user message.
	 *
	 * @since 1.0.5
	 *
	 * @param array<int, array<string, mixed>> $messages OpenAI-format messages.
	 * @return string Seed.
	 */
	private static function get_conversation_seed( array $messages ): string {
		$first_message = '';

		foreach ( $messages as $message ) {
			if ( ! is_array( $message ) || ! isset( $message['role'] ) || 'user' !== $message['role'] ) {
				continue;
			}

			$first_message = self::extract_text( $message['content'] ?? '' );
			break;
		}

		return implode(
			'|',
			[
				'site:' . home_url(),
				'user:' . get_current_user_id(),
				'message:' . $first_message,
			]
		);
	}

	/**
	 * Extracts text from OpenAI message content.
	 *
	 * @since 1.0.5
	 *
	 * @param string|array<int, mixed> $content Message content.
	 * @return string Extracted text.
	 */
	private static function extract_text( $content ): string {
		if ( is_string( $content ) ) {
			return $content;
		}

		if ( ! is_array( $content ) ) {
			return '';
		}

		$parts = [];

		foreach ( $content as $part ) {
			if ( is_array( $part ) && isset( $part['text'] ) && is_string( $part['text'] ) ) {
				$parts[] = $part['text'];
			}
		}

		return implode( "\n", $parts );
	}
}
