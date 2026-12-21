<?php

namespace Transip\Api\CLI\Command\Vps\Usage;

use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Transip\Api\CLI\Command\AbstractCommand;
use Transip\Api\CLI\Command\Field;

class GetByVpsName extends AbstractCommand
{
    protected function configure(): void
    {
        $this->setName('vps:usage:getbyvpsname')
            ->setDescription('Retrieve usage data for the given VPS')
            ->addArgument(Field::VPS_NAME, InputArgument::REQUIRED, Field::VPS_NAME__DESC)
            ->addArgument(Field::VPS_USAGE_TYPES, InputArgument::OPTIONAL, Field::VPS_USAGE_TYPES__DESC . Field::OPTIONAL, '')
            ->addArgument(Field::VPS_USAGE_STARTDATE, InputArgument::OPTIONAL, Field::VPS_USAGE_STARTDATE__DESC . Field::OPTIONAL, 0)
            ->addArgument(Field::VPS_USAGE_ENDDATE, InputArgument::OPTIONAL, Field::VPS_USAGE_ENDDATE__DESC . Field::OPTIONAL, 0)
            ->setHelp('Retrieve CPU, disk, and/or network usage statistics for a VPS. When no date range is specified, the API returns data for the past 24 hours. The range may not exceed one month.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $vpsName       = $input->getArgument(Field::VPS_NAME);
        $typesInput    = $input->getArgument(Field::VPS_USAGE_TYPES);
        $dateTimeStart = (int) $input->getArgument(Field::VPS_USAGE_STARTDATE);
        $dateTimeEnd   = (int) $input->getArgument(Field::VPS_USAGE_ENDDATE);

        $types = (is_string($typesInput) && $typesInput !== '') ? explode(',', $typesInput) : [];

        $usages = $this->getTransipApi()->vpsUsage()->getByVpsName($vpsName, $types, $dateTimeStart, $dateTimeEnd);

        $this->output($usages);
        return 0;
    }
}
