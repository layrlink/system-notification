<?php

namespace Layrlink\LaravelUbuntuNotifier\Drivers\Concerns;

use Closure;
use Layrlink\LaravelUbuntuNotifier\Exceptions\UbuntuNotificationException;
use Symfony\Component\Process\Process;
use Throwable;

trait RunsProcess
{
    protected ?string $lastOutput = null;

    /**
     * @var (Closure(array<int, string>): bool)|null
     */
    protected ?Closure $processRunner = null;

    public function lastOutput(): ?string
    {
        return $this->lastOutput;
    }

    /**
     * @param array<int, string> $command
     */
    protected function runCommand(array $command, bool $throwOnFailure = false): bool
    {
        $this->lastOutput = null;

        if ($this->processRunner !== null) {
            return ($this->processRunner)($command);
        }

        try {
            $process = new Process($command);
            $process->run();

            $output = trim($process->getOutput());
            $this->lastOutput = $output !== '' ? $output : null;

            if (! $process->isSuccessful()) {
                if ($throwOnFailure) {
                    throw UbuntuNotificationException::commandFailed(
                        implode(' ', $command),
                        $process->getErrorOutput(),
                        $process->getExitCode() ?? 1
                    );
                }

                return false;
            }

            return true;
        } catch (UbuntuNotificationException $e) {
            throw $e;
        } catch (Throwable $e) {
            if ($throwOnFailure) {
                throw UbuntuNotificationException::commandFailed(
                    implode(' ', $command),
                    $e->getMessage(),
                    1
                );
            }

            return false;
        }
    }
}
