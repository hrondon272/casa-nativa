export interface CustomerFormData {
    name: string;
    phone_country_code: string;
    phone: string;
    email: string | null;
    notes: string | null;
    addresses: {
        id?: number;
        address: string;
        city: string;
        reference: string | null;
        is_default: boolean;
    }[];
}
