Axioma Page Bundle
=====================
---------
Configuration
---------

# Include bundle in AppKernel.php:

...
new Axioma\PageBundle\PageBundle(),
...

---------
Twig Extension
---------

You can use {{ textpage(%keyword%)|raw }} in twig templates to render content of page.
Also, it's available to pass second boolean parameter (default=false) to get whole Page object ({{ textpage(%keyword%, true) }})
