<?php

namespace Transip\Api\CLI\Command\Vps\Upgrade;

use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Transip\Api\CLI\Command\AbstractCommand;
use Transip\Api\CLI\Command\Field;

class Upgrade extends AbstractCommand
{
    protected function configure(): void
    {
        $this->setName('vps:upgrade:upgrade')
            ->setDescription('Upgrading a VPS by specifying the upgrade name.')
            ->addArgument(Field::VPS_NAME, InputArgument::REQUIRED, Field::VPS_NAME__DESC)
            ->addArgument(Field::PRODUCT_NAME, InputArgument::REQUIRED, Field::PRODUCT_NAME__DESC)
            ->addOption(Field::ACTION_WAIT, 'w', InputOption::VALUE_NONE, Field::ACTION_WAIT_DESC)
            ->setHelp(
                'It’s not possible to downgrade a VPS, as most upgrades cannot be deallocated due to technical reasons (data loss when shrinking the disk space).'
            );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $vpsName       = $input->getArgument(Field::VPS_NAME);
        $productName   = $input->getArgument(Field::PRODUCT_NAME);
        $waitForAction = $input->getOption(Field::ACTION_WAIT);

        $response = $this->getTransipApi()->vpsUpgrades()->upgrade($vpsName, $productName);
        $action = $this->getTransipApi()->actions()->parseActionFromResponse($response);

        if ($action && $waitForAction) {
            $app = $this->getApplication();

            if (!$app) {
                return 0;
            }

            $command = $app->get('action:pollstatus');

            $arguments = [
                'actionUuid' => $action->getUuid(),
            ];

            $actionInput = new ArrayInput($arguments);
            $command->run($actionInput, $output);
        }

        return 0;
    }
}
