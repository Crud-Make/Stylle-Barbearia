import { REGEXP_ONLY_DIGITS } from 'input-otp';
import InputError from '@/components/input-error';
import {
    InputOTP,
    InputOTPGroup,
    InputOTPSlot,
} from '@/components/ui/input-otp';
import { OTP_MAX_LENGTH } from '@/hooks/use-two-factor-auth';

type Props = {
    onChange: (code: string) => void;
    disabled: boolean;
    error?: string;
};

/** Campo do código de 6 dígitos do autenticador, com a mensagem de erro. */
export default function OtpCodeInput({ onChange, disabled, error }: Props) {
    return (
        <div className="flex w-full flex-col items-center space-y-3 py-2">
            <InputOTP
                id="otp"
                name="code"
                maxLength={OTP_MAX_LENGTH}
                onChange={onChange}
                disabled={disabled}
                pattern={REGEXP_ONLY_DIGITS}
                autoFocus
            >
                <InputOTPGroup>
                    {Array.from({ length: OTP_MAX_LENGTH }, (_, index) => (
                        <InputOTPSlot key={index} index={index} />
                    ))}
                </InputOTPGroup>
            </InputOTP>
            <InputError message={error} />
        </div>
    );
}
