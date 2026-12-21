<?php

namespace Transip\Api\CLI\Command\Vps;

use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Transip\Api\CLI\Command\AbstractCommand;
use Transip\Api\CLI\Command\Field;

class GetByTagName extends AbstractCommand
{
    protected function configure(): void
    {
        $this->setName('vps:getbytagname')
            ->setDescription('Get a list of VPSs by tag name(s)')
            ->addArgument(Field::TAG_NAME, InputArgument::REQUIRED, Field::TAG_NAME__DESC . ' (more than one tag, comma separated)')
            ->addArgument(Field::PAGE, InputArgument::OPTIONAL, Field::PAGE__DESC . Field::OPTIONAL, 0)
            ->addArgument(Field::ITEMS_PER_PAGE, InputArgument::OPTIONAL, Field::ITEMS_PER_PAGE__DESC . Field::OPTIONAL, 0);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $tagName = $input->getArgument(Field::TAG_NAME);
        $tagNames = explode(',', $tagName);
        $page = (int) $input->getArgument(Field::PAGE);
        $itemsPerPage = (int) $input->getArgument(Field::ITEMS_PER_PAGE);

        if ($page > 0 || $itemsPerPage > 0) {
            $VPSs = $this->getTransipApi()->vps()->getSelection($page, $itemsPerPage, $tagNames);
        } else {
            $VPSs = $this->getTransipApi()->vps()->getByTagNames($tagNames);
        }

        $this->output($VPSs);
        return 0;
    }
}
