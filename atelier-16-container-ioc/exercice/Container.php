<?php
// =============================================
// EXERCICE ATELIER 16 — Container (auto-wiring)
// Consignes dans README.md (§5)
// =============================================
class Container
{
    private array $bindings = [];

    public function bind(string $abstract, callable $factory): void
    {
        $this->bindings[$abstract] = $factory;
    }

    public function make(string $class): object
    {
        if (isset($this->bindings[$class])) {
            return ($this->bindings[$class])($this);
        }
        return $this->resolve($class);
    }

    // TODO : resolve() — construire la classe via ReflectionClass
    // et résoudre chaque paramètre du constructeur avec $this->make()
    private function resolve(string $class): object
    {
        $reflection = new ReflectionClass($class);
        $constructor = $reflection->getConstructor();

        if ($constructor === null) {
            return $reflection->newInstance();
        }

        $dependencies = [];
        foreach ($constructor->getParameters() as $param) {
            $type = $param->getType();
            if ($type === null || $type->isBuiltin()) {
                throw new RuntimeException("Paramètre non résoluble : {$param->getName()}");
            }
            $dependencies[] = $this->make($type->getName());
        }

        return $reflection->newInstanceArgs($dependencies);
    }
}
