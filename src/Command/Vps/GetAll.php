<?php

namespace Transip\Api\CLI\Command\Vps;

use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Transip\Api\CLI\Command\AbstractCommand;
use Transip\Api\CLI\Command\Field;

class GetAll extends AbstractCommand
{
    protected function configure(): void
    {
        $this->setName('vps:getall')
            ->setDescription('List all VPSs associated with your TransIP account')
            ->addArgument(Field::PAGE, InputArgument::OPTIONAL, Field::PAGE__DESC . Field::OPTIONAL, 0)
            ->addArgument(Field::ITEMS_PER_PAGE, InputArgument::OPTIONAL, Field::ITEMS_PER_PAGE__DESC . Field::OPTIONAL, 0);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $page = (int) $input->getArgument(Field::PAGE);
        $itemsPerPage = (int) $input->getArgument(Field::ITEMS_PER_PAGE);

        if ($page > 0 || $itemsPerPage > 0) {
            $vpss = $this->getTransipApi()->vps()->getSelection($page, $itemsPerPage);
        } else {
            $vpss = $this->getTransipApi()->vps()->getAll();
        }

        $this->output($vpss);
        return 0;
    }
}
