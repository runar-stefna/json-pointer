<?php declare(strict_types=1);

namespace JsonPointer\Tests;

use JsonPointer\BasicDocument;
use PHPUnit\Framework\TestCase;

final class BasicDocumentTest extends TestCase
{
	public function testFindPathWithEncodedSlashes(): void
	{
		$document = new BasicDocument('test', [
			'paths' => [
				'/path1' => [
					'operationId' => 'id1',
					'responses' => [
						200 => [
							'description' => 'ok',
						],
					],
				],
				'/path2' => [
					'operationId' => 'id2',
					'responses' => [
						200 => [
							'description' => 'ok',
						],
					],
				],
				'/path3' => [
					'operationId' => 'id3',
					'responses' => [
						200 => [
							'description' => 'ok',
						],
					],
				],
			],
		]);

		$pathObject = $document->get('/paths/%2Fpath2');
		$this->assertArrayHasKey('operationId', $pathObject);
		$this->assertSame('id2', $pathObject['operationId']);
	}

	public function testFindAllPaths(): void
	{
		$document = new BasicDocument('test', [
			'paths' => [
				'path1' => [
					'operationId' => 'id1',
					'responses' => [
						200 => [
							'description' => 'ok',
						],
					],
				],
				'path2' => [
					'operationId' => 'id2',
					'responses' => [
						200 => [
							'description' => 'ok',
						],
					],
				],
				'path3' => [
					'operationId' => 'id3',
					'responses' => [
						200 => [
							'description' => 'ok',
						],
					],
				],
			],
		]);

		$this->assertCount(3, $document->findAllPaths('responses'));
	}

	public function testRefs(): void
	{
		$document = new BasicDocument('test', [
			'paths' => [
				'path1' => [
					'operationId' => 'id1',
					'responses' => [
						200 => [
							'description' => 'ok',
							'content' => [
								'$ref' => '#/models/test',
							],
						],
					],
				],
				'path2' => [
					'operationId' => 'id2',
					'responses' => [
						200 => [
							'description' => 'ok',
						],
					],
				],
				'path3' => [
					'operationId' => 'id3',
					'responses' => [
						200 => [
							'description' => 'ok',
							'content' => [
								'$ref' => '#/models/test',
							],
						],
					],
				],
			],
		]);

		$this->assertCount(2, $document->findAllPaths('$ref'));
	}
}
