# Adianti Test Kit

Biblioteca para padronizar testes de formularios e consultas em projetos Adianti.

## O que cobre

- filtros/consultas
- insercao
- alteracao
- exclusao

## Instalacao

### Via Packagist (publicado)

```bash
composer require roteiro-testes/adianti-test-kit
```

### Via repositorio git (antes de publicar)

No projeto consumidor, adicione:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/SEU-USUARIO/adianti-test-kit"
    }
  ],
  "require": {
    "roteiro-testes/adianti-test-kit": "dev-main"
  }
}
```

## Uso rapido

```php
use AdiantiTestKit\AdiantiTestKit;

$crudReport = AdiantiTestKit::crud($formDriver)
    ->run(
        ['nome' => 'Cliente Teste', 'email' => 'teste@dominio.com'],
        ['nome' => 'Cliente Alterado']
    );

$filterReport = AdiantiTestKit::filters($queryDriver)
    ->run(['nome' => 'Cliente'], 1);
```

## Como integrar com Adianti

1. Crie uma classe que implemente `FormDriverInterface` e nela chame suas actions/repositorios Adianti.
2. Crie uma classe que implemente `QueryDriverInterface` para executar os filtros.
3. Use os runners em testes PHPUnit do seu projeto.

## Publicacao no Packagist

Siga o guia em `RELEASE.md`.

## Licenca

MIT