# Release Guide

## 1) Pre-requisitos locais

- PHP 8.1+
- Composer instalado e disponivel no PATH
- Git instalado e disponivel no PATH
- Conta no GitHub (ou GitLab/Bitbucket)
- Conta no Packagist vinculada ao seu repositorio

## 2) Subir projeto para git remoto

```bash
git init
git add .
git commit -m "feat: initial adianti test kit"
git branch -M main
git remote add origin https://github.com/SEU-USUARIO/adianti-test-kit.git
git push -u origin main
```

## 3) Validar pacote

```bash
composer validate
composer install
composer test
```

## 4) Versionar (tag semver)

```bash
git tag v0.1.0
git push origin v0.1.0
```

## 5) Publicar no Packagist

1. Acesse https://packagist.org/packages/submit
2. Informe a URL do repositorio git
3. Clique em Submit
4. Em seguida, clique em Update para sincronizar tags

## 6) Instalar em outros projetos

```bash
composer require roteiro-testes/adianti-test-kit
```

## 7) Nova release

```bash
git add .
git commit -m "feat: nova melhoria"
git tag v0.2.0
git push origin main --tags
```