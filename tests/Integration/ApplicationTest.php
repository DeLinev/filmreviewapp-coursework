<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ApplicationTest extends TestCase
{
    private CurlHandle $client;

    protected function setUp(): void
    {
        if (getenv('APP_ENV') !== 'test') {
            self::markTestSkipped('Use test.ps1 to start the isolated HTTP and database tests.');
        }
        $this->newSession();
    }

    private function newSession(): void
    {
        $this->client = curl_init();
        curl_setopt_array($this->client, [
            CURLOPT_COOKIEFILE => '',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
        ]);
    }

    private function request(string $path, int $status = 200, ?array $body = null, bool $ajax = false): string
    {
        $headers = $ajax ? ['X-Requested-With: XMLHttpRequest', 'Content-Type: application/json'] : [];
        curl_setopt($this->client, CURLOPT_URL, 'http://127.0.0.1' . $path);
        curl_setopt($this->client, CURLOPT_HTTPHEADER, $headers);
        if ($body === null) {
            curl_setopt($this->client, CURLOPT_HTTPGET, true);
        } else {
            curl_setopt($this->client, CURLOPT_POSTFIELDS, $ajax
                ? json_encode($body, JSON_THROW_ON_ERROR)
                : http_build_query($body));
        }
        $response = curl_exec($this->client);
        self::assertIsString($response, curl_error($this->client));
        self::assertSame($status, curl_getinfo($this->client, CURLINFO_RESPONSE_CODE), $path);
        return $response;
    }

    private function ajax(string $path, ?array $body = null, int $status = 200): array
    {
        return json_decode($this->request($path, $status, $body, true), true, 512, JSON_THROW_ON_ERROR);
    }

    private function registerMember(): string
    {
        $username = 'tester_' . bin2hex(random_bytes(5));
        $password = bin2hex(random_bytes(8));
        $credentials = compact('username', 'password');
        $this->request('/users/register', 302, $credentials + ['password_repeat' => $password]);
        $this->request('/users/login', 302, $credentials);
        self::assertSame(['User'], $this->ajax('/users/currentUserRoles')['roles']);
        return $username;
    }

    public static function privatePaths(): iterable
    {
        foreach (['/.env', '/.git/config', '/database/init.sql', '/config/database.php',
                  '/app/classes/Core.php', '/composer.json', '/public/index.php'] as $path) {
            yield $path => [$path];
        }
    }

    #[DataProvider('privatePaths')]
    public function testPrivateFilesAreOutsideTheDocumentRoot(string $path): void
    {
        $this->request($path, 404);
    }

    public function testCatalogSearchAndPagination(): void
    {
        self::assertStringContainsString('Page 2 of 3', $this->request('/films?page=2'));
        $search = $this->request('/films?title=matrix&sortBy=Rating');
        self::assertSame(2, substr_count($search, '/films/details?id='));
        self::assertStringContainsString('/images/film_posters/matrix.jpg', $search);
        $this->request('/images/film_posters/matrix.jpg');
        $this->request('/css/styles.css');
        $this->request('/js/films/details.js');
    }

    public function testOnlySignedInMembersCanSeePublicProfiles(): void
    {
        $this->request('/users/getUsers', 302);
        $name = $this->registerMember();
        $this->request('/admin', 302);
        $user = $this->ajax('/users/getUsers?username=' . $name)['users'][0];
        self::assertEqualsCanonicalizing(['UserId', 'Username', 'ProfilePicture'], array_keys($user));
        self::assertSame($name, $user['Username']);
        $this->request('/users/logout', 302);
        $this->request('/users/profile', 302);
    }

    public function testWatchlistIsPersonalAndRemovable(): void
    {
        $this->ajax('/films/addToWatchlist?filmId=1', status: 403);
        $this->registerMember();
        self::assertTrue($this->ajax('/films/addToWatchlist?filmId=1')['isSuccess']);
        self::assertStringContainsString('/films/details?id=1', $this->request('/lists/watchlist'));
        $owner = $this->client;
        $this->newSession();
        $this->registerMember();
        self::assertStringNotContainsString('/films/details?id=1', $this->request('/lists/watchlist'));
        $this->client = $owner;
        self::assertTrue($this->ajax('/films/removeFromWatchlist?filmId=1')['isSuccess']);
        self::assertStringNotContainsString('/films/details?id=1', $this->request('/lists/watchlist'));
    }

    public function testReviewResponsesExcludeCredentials(): void
    {
        $this->registerMember();
        $review = ['filmId' => 2, 'rating' => 8, 'reviewText' => 'Beautiful score.'];
        $added = $this->ajax('/films/addReview', $review);
        self::assertEqualsCanonicalizing(['UserId', 'Username', 'ProfilePicture'], array_keys($added['userData']));
        $review['reviewId'] = $added['reviewId'];
        $review['rating'] = 9;
        $updated = $this->ajax('/films/updateReview', $review);
        self::assertArrayNotHasKey('PasswordHash', $updated['userData']);
        self::assertEquals(9, $updated['updatedRating']);
    }

    public function testReviewOwnershipLikesAndLastRating(): void
    {
        $this->registerMember();
        $review = ['filmId' => 1, 'rating' => 8, 'reviewText' => 'A memorable ending.'];
        $this->ajax('/films/addReview', ['rating' => 11] + $review, 400);
        $created = $this->ajax('/films/addReview', $review);
        $id = $created['reviewId'];
        self::assertEquals(8, $created['updatedRating']);
        $this->ajax('/films/addReview', $review, 400);

        $owner = $this->client;
        $this->newSession();
        $this->registerMember();
        $this->ajax("/films/deleteReview?reviewId=$id", status: 403);
        self::assertTrue($this->ajax("/films/likeReview?reviewId=$id")['isSuccess']);
        $liked = $this->ajax('/films/getReviews?filmId=1')[0];
        self::assertSame(1, $liked['LikesCount']);
        self::assertSame(1, $liked['IsLikedByCurrentUser']);
        self::assertTrue($this->ajax("/films/unlikeReview?reviewId=$id")['isSuccess']);
        self::assertSame(0, $this->ajax('/films/getReviews?filmId=1')[0]['LikesCount']);

        $this->client = $owner;
        $deleted = $this->ajax("/films/deleteReview?reviewId=$id");
        self::assertTrue($deleted['isSuccess']);
        self::assertNull($deleted['updatedRating']);
    }
}
