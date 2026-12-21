<?php

namespace Transip\Api\CLI\Command\Vps;

use Transip\Api\CLI\Command\Field;
use Transip\Api\CLI\Command\AbstractCommand;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class CloneVps extends AbstractCommand
{
    protected function configure(): void
    {
        $this->setName('vps:clonevps')
            ->setDescription('Clone an existing VPS')
            ->addArgument(Field::VPS_NAME, InputArgument::REQUIRED, Field::VPS_NAME__DESC)
            ->addArgument(Field::AVAILABILITY_ZONE, InputArgument::OPTIONAL, Field::AVAILABILITY_ZONE__DESC . Field::OPTIONAL, '')
            ->addArgument(Field::VPS_TARGET_PRODUCT_NAME, InputArgument::OPTIONAL, Field::VPS_TARGET_PRODUCT_NAME__DESC . Field::OPTIONAL, '')
            ->addArgument(Field::VPS_ADDONS, InputArgument::OPTIONAL, Field::VPS_ADDONS__DESC . Field::OPTIONAL, '')
            ->addOption(Field::ACTION_WAIT, 'w', InputOption::VALUE_NONE, Field::ACTION_WAIT_DESC)
            ->setHelp('You must provide the vps name of the VPS to clone, and optionally provide the name of the availability zone where the clone should be created. It is also optional to provide a target product name and a list of addons to be cloned along the vps.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $vpsName = $input->getArgument(Field::VPS_NAME);
        $availabilityZone = $input->getArgument(Field::AVAILABILITY_ZONE);
        $targetProductName = $input->getArgument(Field::VPS_TARGET_PRODUCT_NAME);
        $addons = $input->getArgument(Field::VPS_ADDONS);
        $waitForAction = $input->getOption(Field::ACTION_WAIT);

        $addons = (is_string($addons) && $addons !== '') ? explode(',', $addons) : [];

        $response = $this->getTransipApi()->vps()->cloneVps($vpsName, $availabilityZone, $targetProductName, $addons);
        $action = $this->getTransipApi()->actions()->parseActionFromResponse($response);

        if ($action && $waitForAction) {
            $app = $this->getApplication();

            if (!$app) {
                return 0;
            }

            $command = $app->get('action:pollstatus');
                
            $arguments = [
                'actionUuid'        => $action->getUuid()
            ];

            $actionInput = new ArrayInput($arguments);
            $command->run($actionInput, $output);
        }
        return 0;
    }
}
