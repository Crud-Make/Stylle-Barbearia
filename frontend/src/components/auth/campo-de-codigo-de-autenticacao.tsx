import { REGEXP_ONLY_DIGITS } from 'input-otp';
import InputError from '@/components/input-error';
import {
    InputOTP,
    InputOTPGroup,
    InputOTPSlot,
} from '@/components/ui/input-otp';
import { OTP_MAX_LENGTH } from '@/hooks/use-two-factor-auth';

type Props = {
    code: string;
    onChange: (value: string) => void;
    processing: boolean;
    error?: string;
};

/** Campo de código de seis dígitos do aplicativo autenticador. */
export default function CampoDeCodigoDeAutenticacao({
    code,
    onChange,
    processing,
    error,
}: Props) {
    return (
        <div className="flex flex-col items-center justify-center space-y-3 text-center">
            <div className="flex w-full items-center justify-center">
                <InputOTP
                    name="code"
                    maxLength={OTP_MAX_LENGTH}
                    value={code}
                    onChange={onChange}
                    disabled={processing}
                    pattern={REGEXP_ONLY_DIGITS}
                    autoFocus
                >
                    <InputOTPGroup>
                        {Array.from({ length: OTP_MAX_LENGTH }, (_, index) => (
                            <InputOTPSlot key={index} index={index} />
                        ))}
                    </InputOTPGroup>
                </InputOTP>
            </div>
            <InputError message={error} />
        </div>
    );
}
