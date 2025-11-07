<?php

namespace App\Console;

use App\Service\UserService;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:create-admin',
    description: 'Create default admin user',
)]
class CreateAdminCommand extends Command
{
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        parent::__construct();
        $this->userService = $userService;
    }

    protected function configure(): void
    {
        $this
            ->addOption('email', null, InputOption::VALUE_REQUIRED, 'Admin email', 'admin@mail.ru')
            ->addOption('password', null, InputOption::VALUE_REQUIRED, 'Admin password (if not provided, will be generated)')
            ->addOption('first-name', null, InputOption::VALUE_REQUIRED, 'First name', 'Admin')
            ->addOption('last-name', null, InputOption::VALUE_REQUIRED, 'Last name', 'Adminov')
            ->addOption('position', null, InputOption::VALUE_REQUIRED, 'Position', 'Administrator');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $email = $input->getOption('email');
        $password = $input->getOption('password');
        $firstName = $input->getOption('first-name');
        $lastName = $input->getOption('last-name');
        $position = $input->getOption('position');

        try {
            if ($this->userService->getUserByEmail($email)) {
                $io->warning('Admin user with this email already exists!');
                return Command::FAILURE;
            }

            $passwordGenerated = false;
            if (empty($password)) {
                $password = $this->userService->createPassword();
                $passwordGenerated = true;
            }

            $admin = $this->userService->createUser(
                $email,
                $password,
                $firstName,
                $lastName,
                null,
                $position,
                null,
                null
            );

            $this->userService->updateUser($admin, ['roles' => ["ROLE_ADMIN"]]);

            $io->success('Admin user created successfully!');

            if ($passwordGenerated) {
                $io->success('Generated password: ' . $password);
                $io->warning('Please save this password - you will not see it again!');
            }

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $io->error('Error creating admin: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
