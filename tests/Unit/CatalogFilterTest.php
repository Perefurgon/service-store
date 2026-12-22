<?php

namespace Tests\Unit;

use App\Enums\PricingModel;
use App\Support\CatalogFilter;
use Illuminate\Http\Request;
use PHPUnit\Framework\TestCase;

/** Модульный тест: класс проверяется отдельно, без базы данных и без запуска Laravel. */
class CatalogFilterTest extends TestCase
{
    public function test_reads_values_from_query_string(): void
    {
        $filter = CatalogFilter::fromRequest(Request::create('/services?q=+crm+&tag=api&pricing=FREE&sort=rating'));

        $this->assertSame('crm', $filter->q);
        $this->assertSame('api', $filter->tag);
        $this->assertSame(PricingModel::Free, $filter->pricing);
        $this->assertSame('rating', $filter->sort);
        $this->assertTrue($filter->isActive());
    }

    public function test_ignores_wrong_values(): void
    {
        $filter = CatalogFilter::fromRequest(Request::create('/services?q[]=1&pricing=WRONG&sort=password'));

        $this->assertNull($filter->q);
        $this->assertNull($filter->pricing);
        $this->assertSame('name', $filter->sort);
        $this->assertFalse($filter->isActive());
    }
}
