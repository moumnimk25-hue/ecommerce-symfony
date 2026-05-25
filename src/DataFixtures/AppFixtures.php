<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Categories
        $electronics = new Category();
        $electronics->setName('Electronics');

        $clothes = new Category();
        $clothes->setName('Clothes');

        $manager->persist($electronics);
        $manager->persist($clothes);

        // Products
        $product1 = new Product();
        $product1->setTitle('Laptop');
        $product1->setDescription('Good laptop');
        $product1->setPrice(1200);
        $product1->setCategory($electronics);

        $product2 = new Product();
        $product2->setTitle('Tshirt');
        $product2->setDescription('Nice tshirt');
        $product2->setPrice(30);
        $product2->setCategory($clothes);

        $manager->persist($product1);
        $manager->persist($product2);

        $manager->flush();
    }
}
