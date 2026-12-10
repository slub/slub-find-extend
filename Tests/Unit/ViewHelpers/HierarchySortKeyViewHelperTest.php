<?php

namespace Slub\SlubFindExtend\Tests\Unit\ViewHelpers;

use Slub\SlubFindExtend\ViewHelpers\Data\HierarchySortKeyViewHelper;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;

class HierarchySortKeyViewHelperTest extends UnitTestCase
{
    /**
     * @test
     * @dataProvider parentDocumentProvider
     */
    public function sortsChildrenUsingParentId($parentDocument)
    {
        $first = [
            'id' => 'first',
            'hierarchy_parent_id' => ['other', 'parent'],
            'sort_in_hierarchy_str_mv' => ['1', '2'],
            'publishDateSort' => '2000',
        ];
        $second = [
            'id' => 'second',
            'hierarchy_parent_id' => ['other', 'parent'],
            'sort_in_hierarchy_str_mv' => ['2', '1'],
            'publishDateSort' => '2020',
        ];

        $result = HierarchySortKeyViewHelper::renderStatic(
            ['document' => $parentDocument, 'documents' => [$second, $first]],
            function () {},
            $this->createMock(RenderingContextInterface::class)
        );

        self::assertSame([$first, $second], $result['documents']);
    }

    public function parentDocumentProvider(): array
    {
        return [
            'array' => [['id' => 'parent']],
            'array access object' => [new \ArrayObject(['id' => 'parent'])],
            'property object' => [(object)['id' => 'parent']],
        ];
    }
}
