Axioma Page Bundle
======================

Add text pages for your project

Features
-------------

- Adds fully functional section to the SonataAdmin

Preview
-------------
![Page Bundle](https://www.dropbox.com/s/jnmkyouka453k2b/Screenshot%202014-05-18%2020.57.30.png)

Installation
-------------

1. Add bundle into composer.json
2. And add axioma repository for all our bundles
3. Download PageBundle via composer
4. Enable the Bundle
5. Install assets

***

#### 1. Add line to the block "require":

```yaml
"axioma/page-bundle": "dev-master"
```

#### 2. Add "repositories" block if not exists or add line to existing:

```yaml
{
    "repositories": [
        {
            "type": "composer",
            "url": "http://packages.axioma.lv"
        }
    ]
}
```

#### 3. Run composer

```bash
composer update axioma/page-bundle
```

#### 4. Enable bundles in AppKernel.php

```php
new Axioma\PageBundle\PageBundle(),
```

#### 5. Install new assets

```bash
php app/console assets:publish web --symlink
```