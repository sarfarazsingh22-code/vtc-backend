<?php

namespace App\Command;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:seed-categories',
    description: 'Seed initial categories',
)]
class SeedCategoriesCommand extends Command
{
    public function __construct(
        private CategoryRepository $categoryRepository
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $categories = ['Work', 'Personal', 'Shopping', 'Ideas', 'Important'];

        foreach ($categories as $categoryName) {
            if (!$this->categoryRepository->findByName($categoryName)) {
                $category = new Category();
                $category->setName($categoryName);
                $this->categoryRepository->save($category, true);
                $output->writeLn("Created category: {$categoryName}");
            }
        }

        $output->writeln('Categories seeded successfully!');

        return Command::SUCCESS;
    }
}
