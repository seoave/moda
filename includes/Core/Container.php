<?php

namespace WP_Moda\Core;

use Exception;
use ReflectionClass;
use ReflectionException;
use Psr\Container\ContainerInterface;

/**
 * Custom Dependency Injection Container with Auto-wiring.
 */
class Container implements ContainerInterface
{
    /** @var array<string, mixed> Cached service instances */
    private array $instances = [];

    /** @var array<string, callable> Manual service definitions */
    private array $bindings = [];

    /**
     * Manually set a service or a factory.
     */
    public function set(string $id, callable $factory): void
    {
        $this->bindings[$id] = $factory;
    }

    /**
     * Get a service instance.
     * * @template T
     * @param class-string<T>|string $id
     * @return T
     * @throws Exception
     */
    public function get(string $id)
    {
        if (isset($this->instances[$id])) {
            return $this->instances[$id];
        }

        if (isset($this->bindings[$id])) {
            $this->instances[$id] = $this->bindings[$id]($this);
            return $this->instances[$id];
        }

        if (class_exists($id)) {
            $this->instances[$id] = $this->resolve($id);
            return $this->instances[$id];
        }

        throw new Exception("Service or class [$id] could not be resolved.");
    }

    /**
     * Recursive resolution of class dependencies.
     * @throws ReflectionException
     * @throws Exception
     */
    private function resolve(string $class)
    {
        $reflection = new ReflectionClass($class);

        if (!$reflection->isInstantiable()) {
            throw new Exception("Class [$class] is not instantiable.");
        }

        $constructor = $reflection->getConstructor();

        if (is_null($constructor)) {
            return new $class();
        }

        $parameters = $constructor->getParameters();
        $dependencies = $this->resolveDependencies($parameters);

        return $reflection->newInstanceArgs($dependencies);
    }

    /**
     * Resolve each constructor parameter.
     * @throws Exception
     */
    private function resolveDependencies(array $parameters): array
    {
        $dependencies = [];

        foreach ($parameters as $parameter) {
            $dependency = $parameter->getType();
            $name = $parameter->getName();

            if ($this->has($name)) {
                $dependencies[] = $this->get($name);
                continue;
            }

            if ($dependency && !$dependency->isBuiltin()) {
                $dependencies[] = $this->get($dependency->getName());
                continue;
            }

            if ($parameter->isDefaultValueAvailable()) {
                $dependencies[] = $parameter->getDefaultValue();
                continue;
            }

            throw new Exception(
                "Could not resolve parameter [$name] "
                . "in class [{$parameter->getDeclaringClass()->getName()}]."
            );
        }

        return $dependencies;
    }

    /**
     * Check if a service exists.
     */
    public function has(string $id): bool
    {
        return isset($this->instances[$id]) || isset($this->bindings[$id]) || class_exists($id);
    }
}
