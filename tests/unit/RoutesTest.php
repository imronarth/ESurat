<?php

use CodeIgniter\Test\CIUnitTestCase;
use Config\Documents;

final class RoutesTest extends CIUnitTestCase
{
    public function testExplicitHandlersExist(): void
    {
        $this->resetServices();
        require APPPATH . 'Config/Routes.php';
        $this->assertFalse($routes->shouldAutoRoute());
        $this->assertContains('csrf', config('Filters')->globals['before']);
        $get = $routes->getRoutes('GET');
        $post = $routes->getRoutes('POST');
        foreach (array_merge(array_values($get), array_values($post)) as $handler) {
            if (!is_string($handler) || strpos($handler, '::') === false) {
                continue;
            }
            [$class, $action] = explode('::', explode('/', $handler)[0]);
            $this->assertTrue(method_exists($class, $action), $handler);
        }
        foreach (config('Documents')->prefixes as $prefix => $doc) {
            $this->assertArrayHasKey("$prefix/template_excel", $get);
            $this->assertArrayHasKey("$prefix/save", $post);
            $this->assertArrayNotHasKey("$prefix/save", $get);
            $alias = $doc['type'] . $doc['division'];
            foreach (['clear', 'dokumen'] as $section) {
                $this->assertArrayHasKey("$section/$alias", $post);
                $this->assertArrayNotHasKey("$section/$alias", $get);
            }
        }
        foreach (['smit', 'itprgs', 'itbusol', 'all'] as $scope) {
            foreach (['clear', 'dokumen', 'excel'] as $section) {
                $this->assertArrayHasKey("$section/$scope", $post);
            }
        }
    }

    public function testPostWithoutTokenIsRejected(): void
    {
        $request = new \CodeIgniter\HTTP\IncomingRequest(
            config('App'),
            new \CodeIgniter\HTTP\URI('http://localhost/login'),
            '',
            new \CodeIgniter\HTTP\UserAgent()
        );
        $request->setMethod('POST');

        $oldPost = $_POST;
        $_POST   = [];

        try {
            $this->expectException(\CodeIgniter\Security\Exceptions\SecurityException::class);
            service('security')->verify($request);
        } finally {
            $_POST = $oldPost;
        }
    }
}
